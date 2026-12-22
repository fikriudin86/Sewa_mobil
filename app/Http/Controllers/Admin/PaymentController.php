<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:pending,verified,rejected',
            ],
        ]);

        $query = Payment::with([
            'booking.user',
            'booking.car',
        ]);

        // Pencarian pembayaran
        if (!empty($validated['search'])) {

            $search = trim($validated['search']);

            $query->whereHas('booking', function ($q) use ($search) {

                $q->where(
                    'booking_code',
                    'like',
                    "%{$search}%"
                )->orWhereHas('user', function ($user) use ($search) {

                    $user->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );

                })->orWhereHas('car', function ($car) use ($search) {

                    $car->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );

                });

            });

        }

        // Filter status
        if (!empty($validated['status'])) {
            $query->where(
                'status',
                $validated['status']
            );
        }

        $payments = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Statistik pembayaran
        $totalPayments = Payment::count();

        $pendingPayments = Payment::where(
            'status',
            'pending'
        )->count();

        $verifiedPayments = Payment::where(
            'status',
            'verified'
        )->count();

        $rejectedPayments = Payment::where(
            'status',
            'rejected'
        )->count();

        return view('admin.payments.index', compact(
            'payments',
            'totalPayments',
            'pendingPayments',
            'verifiedPayments',
            'rejectedPayments'
        ));
    }
    // Menampilkan detail pembayaran
public function show(Payment $payment)
{
    // Mengambil data yang berhubungan dengan pembayaran
    $payment->load([
        'booking.user',
        'booking.car.category',
        'reviewer',
    ]);

    // Memeriksa keberadaan bukti pembayaran
    $path = $this->proofPath($payment);

    $hasProof = $path !== null
        && Storage::disk('payment_proofs')->exists($path);

    return view('admin.payments.show', compact(
        'payment',
        'hasProof'
    ));
}
// Memastikan path bukti pembayaran sesuai pesanan
private function proofPath(Payment $payment): ?string
{
    $path = $payment->payment_proof;

    if (!is_string($path) || $path === '') {
        return null;
    }

    $pattern = '#\Abookings/'
        . (int) $payment->booking_id
        . '/[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)\z#i';

    if (preg_match($pattern, $path) !== 1) {
        return null;
    }

    return $path;
}
// Menampilkan bukti pembayaran dari storage privat
public function proof(Payment $payment)
{
    abort_unless(auth()->user()?->role === 'admin', 403);

    $path = $this->proofPath($payment);

    abort_if(
        $path === null,
        404,
        'Bukti pembayaran tidak ditemukan.'
    );

    $disk = Storage::disk('payment_proofs');

    // Memastikan file tersedia
    abort_unless(
        $disk->exists($path),
        404,
        'File bukti pembayaran tidak ditemukan.'
    );

    // Memeriksa tipe file
    $mimeType = $disk->mimeType($path);

    abort_unless(
        in_array($mimeType, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true),
        415,
        'Format bukti pembayaran tidak didukung.'
    );

    // Menampilkan gambar melalui Laravel
    return $disk->response(
        $path,
        basename($path),
        [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ],
        'inline'
    );
}
public function verify(Request $request, Payment $payment)
{
    return $this->reviewPayment(
        $request,
        $payment,
        true
    );
}
public function reject(Request $request, Payment $payment)
{
    $validated = $request->validate([

        'rejection_reason' => [
            'required',
            'string',
            'min:5',
            'max:1000',
        ],

    ], [

        'rejection_reason.required' =>
            'Alasan penolakan wajib diisi.',

        'rejection_reason.min' =>
            'Alasan penolakan minimal 5 karakter.',

        'rejection_reason.max' =>
            'Alasan penolakan maksimal 1000 karakter.',

    ]);

    return $this->reviewPayment(
        $request,
        $payment,
        false,
        $validated['rejection_reason']
    );
}
private function reviewPayment(
    Request $request,
    Payment $payment,
    bool $approve,
    ?string $reason = null
) {
    // 1. Pemeriksaan administrator
    abort_unless(
        $request->user()?->role === 'admin',
        403
    );

    // 2. Membatasi proses pada simulasi lokal
    abort_unless(
        app()->environment('local')
            && config('payment.bank.enabled') === false,
        403,
        'Verifikasi pembayaran sungguhan belum diaktifkan.'
    );

    DB::transaction(function () use (
        $request,
        $payment,
        $approve,
        $reason
    ) {

        // 3. Mengunci data pesanan
        $booking = Booking::query()
            ->whereKey($payment->booking_id)
            ->lockForUpdate()
            ->firstOrFail();

        // 4. Mengunci data pembayaran
        $lockedPayment = Payment::query()
            ->whereKey($payment->id)
            ->where('booking_id', $booking->id)
            ->lockForUpdate()
            ->firstOrFail();

        // 5. Memastikan pembayaran simulasi
        abort_unless(
            $lockedPayment->is_simulation,
            403,
            'Pembayaran ini bukan pembayaran simulasi.'
        );

        // 6. Memastikan pembayaran belum diproses
        if ($lockedPayment->status !== 'pending'
            || $booking->status !== 'waiting_payment') {

            throw ValidationException::withMessages([
                'payment' =>
                    'Pembayaran ini sudah diproses atau status pesanan tidak sesuai.',
            ]);
        }

        // 7. Memastikan hanya ada satu pembayaran aktif
        $activePayments = $booking->payments()
            ->whereIn('status', [
                'pending',
                'verified',
            ])
            ->count();

        if ($activePayments !== 1) {

            throw ValidationException::withMessages([
                'payment' =>
                    'Ditemukan data pembayaran aktif yang tidak sesuai.',
            ]);
        }

        $now = now();

        // 8. Proses verifikasi pembayaran
        if ($approve) {

            // Memastikan nominal pembayaran sesuai
            if ($lockedPayment->amount !== $booking->total_price) {

                throw ValidationException::withMessages([
                    'payment' =>
                        'Nominal pembayaran tidak sesuai dengan total pesanan.',
                ]);
            }

            // Memastikan bukti dikirim sebelum deadline
            if (!$booking->payment_deadline
                || $lockedPayment->created_at->gt(
                    $booking->payment_deadline
                )) {

                throw ValidationException::withMessages([
                    'payment' =>
                        'Bukti pembayaran dikirim melewati batas waktu.',
                ]);
            }

            // Memastikan pengambilan belum terlewati
            if ($booking->start_date->lte($now)) {

                throw ValidationException::withMessages([
                    'payment' =>
                        'Jadwal pengambilan kendaraan telah terlewati.',
                ]);
            }

            // Memeriksa file bukti pembayaran
            $path = $this->proofPath($lockedPayment);

            $disk = Storage::disk('payment_proofs');

            if (!$path || !$disk->exists($path)) {

                throw ValidationException::withMessages([
                    'payment' =>
                        'File bukti pembayaran tidak ditemukan.',
                ]);
            }

            // Memeriksa tipe file
            if (!in_array($disk->mimeType($path), [
                'image/jpeg',
                'image/png',
                'image/webp',
            ], true)) {

                throw ValidationException::withMessages([
                    'payment' =>
                        'Format bukti pembayaran tidak valid.',
                ]);
            }

            // Update status pembayaran
            $lockedPayment->update([
                'status' => 'verified',
                'verified_at' => $now,
                'reviewed_at' => $now,
                'reviewed_by' => $request->user()->id,
                'rejection_reason' => null,
                'paid_at' => null,
            ]);

            // Pembayaran diterima, pesanan siap serah terima.
            $booking->update([
                'status' => 'paid',
                'cancelled_at' => null,
                'cancellation_reason' => null,
            ]);

        } else {

            // 9. Proses penolakan pembayaran
            $lockedPayment->update([
                'status' => 'rejected',
                'reviewed_at' => $now,
                'reviewed_by' => $request->user()->id,
                'rejection_reason' => $reason,
                'verified_at' => null,
                'paid_at' => null,
            ]);

            // Memeriksa kesempatan pembayaran ulang
            $canRetry = $booking->payment_deadline !== null
                && $booking->payment_deadline->gt($now)
                && $booking->start_date->gt($now);

            // Update status pesanan
            $booking->update([
                'status' => $canRetry ? 'approved' : 'cancelled',
                'cancelled_at' => $canRetry ? null : $now,
                'cancellation_reason' => $canRetry ? null :
                    'Bukti pembayaran ditolak dan kesempatan pembayaran ulang sudah berakhir atau tidak tersedia.',
            ]);

        }

    });

    // 10. Kembali ke halaman detail pembayaran
    return redirect()
        ->route('admin.payments.show', $payment)
        ->with(
            'success',
            $approve
                ? 'Pembayaran simulasi berhasil diverifikasi.'
                : 'Bukti pembayaran berhasil ditolak.'
        );
}
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function show(Request $request, Booking $booking)
    {
        // Memastikan pelanggan adalah pemilik pesanan
        abort_unless(
            (int) $booking->user_id ===
            (int) $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pembayaran ini.'
        );

        // Mencegah pembayaran ulang
        if ($booking->status === 'waiting_payment') {
            return redirect()
                ->route('bookings.show', $booking)
                ->with(
                    'error',
                    'Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi.'
                );
        }

        // Hanya pesanan approved dapat melakukan pembayaran
        abort_unless(
            $booking->status === 'approved',
            403,
            'Pesanan ini belum dapat dibayar.'
        );

        $now = now();

        // Memastikan batas pembayaran tersedia
        abort_if(
            !$booking->payment_deadline,
            403,
            'Batas waktu pembayaran belum tersedia.'
        );

        // Memastikan pembayaran belum kedaluwarsa
        abort_if(
            $booking->payment_deadline->lte($now),
            403,
            'Batas waktu pembayaran telah terlewati.'
        );

        // Memastikan jadwal pengambilan belum terlewati
        abort_if(
            $booking->start_date->lte($now),
            403,
            'Waktu pengambilan kendaraan telah terlewati.'
        );

        $booking->load(['car.category']);

        return view('customer.payments.show', compact(
            'booking'
        ));
    }

    public function store(Request $request, Booking $booking)
    {
        // 1. Memastikan pelanggan adalah pemilik pesanan
        abort_unless(
            (int) $booking->user_id ===
            (int) $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pembayaran ini.'
        );

        // 2. Untuk sementara, hanya izinkan pengujian lokal
        abort_unless(
            app()->environment('local')
            && config('payment.test_uploads') === true
            && config('payment.bank.enabled') === false,
            403,
            'Pengiriman bukti pembayaran belum diaktifkan.'
        );

        // 3. Validasi file melalui Laravel
        $validated = $request->validate([
            'payment_proof' => [
                'bail',
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.file' => 'Bukti pembayaran harus berupa file.',
            'payment_proof.image' => 'Bukti pembayaran harus berupa gambar yang valid.',
            'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.extensions' => 'Ekstensi file tidak diperbolehkan.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
            'payment_proof.uploaded' => 'Bukti pembayaran gagal diunggah. Periksa batas upload server.',
        ]);

        // Menyimpan lokasi file untuk penanganan kegagalan
        $storedPath = null;

        try {

            DB::transaction(function () use (
                $request,
                $booking,
                $validated,
                &$storedPath
            ) {

                // 4. Mengunci data pesanan
                $lockedBooking = Booking::query()
                    ->whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memeriksa ulang kepemilikan pesanan
                abort_unless(
                    (int) $lockedBooking->user_id ===
                    (int) $request->user()->id,
                    403,
                    'Anda tidak memiliki akses ke pesanan ini.'
                );

                // 5. Memastikan status pesanan memenuhi syarat Mencegah pengiriman ulang bukti pembayaran
                if ($lockedBooking->status === 'waiting_payment') {
                    throw ValidationException::withMessages([
                        'payment_proof' => 
                            'Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi.',
                    ]);
                }

                // Hanya pesanan yang disetujui dapat melakukan pembayaran
                if ($lockedBooking->status !== 'approved') {
                    throw ValidationException::withMessages([
                        'payment_proof' =>
                            'Pesanan ini tidak dapat melakukan pembayaran.',
                    ]);
                }

                $now = now();

                // 6. Memeriksa batas waktu pembayaran
                if (
                    !$lockedBooking->payment_deadline ||
                    $lockedBooking->payment_deadline->lte($now)
                ) {

                    throw ValidationException::withMessages([

                        'payment_proof' =>
                            'Batas waktu pembayaran telah terlewati '
                            . 'atau belum tersedia.',

                    ]);

                }

                // Memeriksa jadwal pengambilan
                if ($lockedBooking->start_date->lte($now)) {

                    throw ValidationException::withMessages([

                        'payment_proof' =>
                            'Waktu pengambilan kendaraan telah terlewati.',

                    ]);

                }

                // 7. Mencegah pembayaran ganda
                $existingPayment = $lockedBooking->payments()
                    ->whereIn('status', [
                        'pending',
                        'verified'
                    ])
                    ->exists();

                if ($existingPayment) {

                    throw ValidationException::withMessages([

                        'payment_proof' =>
                            'Bukti pembayaran sudah pernah dikirim '
                            . 'atau pembayaran telah terverifikasi.',

                    ]);

                }

                // 8. Menyimpan gambar pada penyimpanan privat
                $storedPath = $validated['payment_proof']
                    ->store(
                        'bookings/' . $lockedBooking->id,
                        'payment_proofs'
                    );

                if (
                    !is_string($storedPath) ||
                    $storedPath === ''
                ) {

                    throw new \RuntimeException(
                        'Bukti pembayaran gagal disimpan.'
                    );

                }

                // 9. Menyimpan transaksi pembayaran
                $lockedBooking->payments()->create([

                    'amount' => $lockedBooking->total_price,

                    'payment_method' => 'bank_transfer',

                    'payment_proof' => $storedPath,

                    'status' => 'pending',

                    'paid_at' => null,

                    'verified_at' => null,

                    'notes' =>
                        'SIMULASI: Bukti pembayaran untuk pengujian lokal.',

                    'is_simulation' => true,

                ]);

                // 10. Memperbarui status pesanan
                $lockedBooking->update([

                    'status' => 'waiting_payment',

                ]);

            });

        } catch (\Throwable $e) {

            // Menghapus file jika transaksi database gagal
            if (is_string($storedPath) && $storedPath !== '') {

                try {

                    Storage::disk('payment_proofs')
                        ->delete($storedPath);

                } catch (\Throwable $cleanupException) {

                    report($cleanupException);

                }

            }

            if (
                $e instanceof ValidationException ||
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException
            ) {
                throw $e;
            }

            report($e);

            return redirect()
                ->route('bookings.show', $booking)
                ->with(
                    'error',
                    'Bukti pembayaran gagal disimpan. Silakan coba kembali atau hubungi administrator.'
                );

        }

        // 11. Kembali ke halaman detail pesanan
        return redirect()
            ->route('bookings.show', $booking)
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim. '
                . 'Silakan menunggu verifikasi administrator.'
            );
            
    }

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HandoverController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:paid,ongoing,completed'],
        ]);

        $query = Booking::with(['user', 'car', 'latestPayment'])
            ->whereIn('status', ['paid', 'ongoing', 'completed']);

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) =>
                        $user->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('car', fn ($car) =>
                        $car->where('name', 'like', "%{$search}%")
                            ->orWhere('plate_number', 'like', "%{$search}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $bookings = $query->orderBy('start_date')->orderBy('id')
            ->paginate(10)->withQueryString();

        $paidCount = Booking::where('status', 'paid')->count();
        $ongoingCount = Booking::where('status', 'ongoing')->count();
        $completedCount = Booking::where('status', 'completed')->count();

        return view('admin.handovers.index', compact(
            'bookings', 'paidCount', 'ongoingCount', 'completedCount'
        ));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        // Sistem pembayaran masih simulasi lokal.
        abort_unless(app()->environment('local')
            && config('payment.bank.enabled') === false, 403,
            'Serah terima saat ini hanya untuk pengujian lokal.');

        $validated = $request->validate([
            'handover_notes' => ['required', 'string', 'min:5', 'max:1000'],
            'confirm_handover' => ['accepted'],
        ], [
            'handover_notes.required' => 'Isi catatan kondisi kendaraan.',
            'handover_notes.min' => 'Catatan minimal 5 karakter.',
            'handover_notes.max' => 'Catatan maksimal 1000 karakter.',
            'confirm_handover.accepted' => 'Konfirmasi pemeriksaan kendaraan wajib dicentang.',
        ]);

        DB::transaction(function () use ($request, $booking, $validated) {
            // Urutan lock: mobil dahulu, lalu pesanan (sama dengan booking baru).
            $car = Car::query()->whereKey($booking->car_id)
                ->lockForUpdate()->firstOrFail();

            $locked = Booking::query()->whereKey($booking->id)
                ->where('car_id', $car->id)
                ->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'paid' || $locked->picked_up_at !== null) {
                throw ValidationException::withMessages([
                    'handover' => 'Pesanan belum lunas atau sudah pernah diserahterimakan.',
                ]);
            }

            $now = now();

            if ($now->lt($locked->start_date) || $now->gte($locked->end_date)) {
                throw ValidationException::withMessages([
                    'handover' => 'Serah terima hanya dapat dilakukan selama jadwal sewa.',
                ]);
            }

            $activePayments = $locked->payments()
                ->whereIn('status', ['pending', 'verified'])
                ->lockForUpdate()->get();

            $payment = $activePayments->first();

            if ($activePayments->count() !== 1
                || !$payment || $payment->status !== 'verified'
                || !$payment->is_simulation || !$payment->verified_at
                || $payment->amount !== $locked->total_price) {
                throw ValidationException::withMessages([
                    'handover' => 'Pembayaran simulasi terverifikasi belum sesuai.',
                ]);
            }

            if ($car->status !== 'available'
                || $car->bookings()->where('status', 'ongoing')->exists()) {
                throw ValidationException::withMessages([
                    'handover' => 'Kendaraan belum tersedia untuk diserahkan.',
                ]);
            }

            $locked->update([
                'status' => 'ongoing',
                'picked_up_at' => $now,
                'handed_over_by' => $request->user()->id,
                'handover_notes' => $validated['handover_notes'],
            ]);

            $car->update(['status' => 'rented']);
        }, 3);

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Serah terima simulasi berhasil dicatat.');
    }
}

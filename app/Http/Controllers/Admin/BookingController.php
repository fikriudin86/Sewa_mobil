<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'car']);

        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where('booking_code', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    })

                    ->orWhereHas('car', function ($car) use ($search) {
                        $car->where('name', 'like', "%{$search}%");
                    });

            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalBookings = Booking::count();

        $pendingBookings = Booking::where(
            'status', 'pending'
        )->count();

        $approvedBookings = Booking::whereIn('status', [
            'approved',
            'waiting_payment',
            'paid',
            'ongoing',
            'completed'
        ])->count();

        $rejectedBookings = Booking::where(
            'status', 'rejected'
        )->count();

        return view('admin.bookings.index', compact(
            'bookings',
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'rejectedBookings'
        ));
    }
    public function show(Booking $booking)
    {
        $booking->load(['user', 'car.category', 'latestPayment', 'handedOverBy']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($booking, $validated) {

            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $booking->status !== 'pending',
                422,
                'Pesanan ini sudah diproses.'
            );

            $now = now();

            abort_if(
                $booking->start_date->lte($now),
                422,
                'Waktu pengambilan kendaraan sudah terlewati.'
            );

            $deadline = $now->copy()->addHours(24);

            if ($deadline->gt($booking->start_date)) {
                $deadline = $booking->start_date->copy();
            }

            $booking->update([
                'status' => 'approved',
                'approved_at' => $now,
                'payment_deadline' => $deadline,
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pesanan berhasil disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:1000'],
        ], [
            'admin_notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($booking, $validated) {

            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $booking->status !== 'pending',
                422,
                'Pesanan ini sudah diproses.'
            );

            $booking->update([
                'status' => 'rejected',
                'approved_at' => null,
                'payment_deadline' => null,
                'admin_notes' => $validated['admin_notes'],
            ]);

        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Pesanan berhasil ditolak.');
    }
}

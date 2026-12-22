<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Services\LateFeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:ongoing,overdue,completed'],
        ]);

        $now = now()->startOfSecond();
        $query = Booking::with(['user', 'car', 'carReturn'])
            ->whereIn('status', ['ongoing', 'completed']);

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

        $status = $filters['status'] ?? null;
        if ($status === 'overdue') {
            $query->where('status', 'ongoing')->where('end_date', '<', $now);
        } elseif ($status) {
            $query->where('status', $status);
        }

        $bookings = $query->orderByRaw("CASE WHEN status = 'ongoing' THEN 0 ELSE 1 END")
            ->orderBy('end_date')->orderBy('id')->paginate(10)->withQueryString();

        $ongoingCount = Booking::where('status', 'ongoing')->count();
        $overdueCount = Booking::where('status', 'ongoing')->where('end_date', '<', $now)->count();
        $completedCount = Booking::where('status', 'completed')->count();

        return view('admin.returns.index', compact(
            'bookings', 'now', 'ongoingCount', 'overdueCount', 'completedCount'
        ));
    }

    public function show(Booking $booking, LateFeeService $fees)
    {
        abort_unless(in_array($booking->status, ['ongoing', 'completed'], true), 404);
        $booking->load(['user', 'car', 'latestPayment', 'carReturn.receivedBy', 'carReturn.settledBy']);
        $quote = $booking->status === 'ongoing' ? $fees->calculate($booking, now()->startOfSecond()) : null;
        $simulation = app()->environment('local')
            && config('payment.bank.enabled') === false
            && $booking->latestPayment?->is_simulation
            && $booking->latestPayment?->status === 'verified';

        return view('admin.returns.show', compact('booking', 'quote', 'simulation'));
    }

    private function ensureSimulation(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin'
            && app()->environment('local')
            && config('payment.bank.enabled') === false, 403,
            'Pengembalian dan penyelesaian denda saat ini hanya untuk simulasi lokal.');
    }

    private function ensureVerifiedPayment(Booking $booking): void
    {
        $active = $booking->payments()->whereIn('status', ['pending', 'verified'])
            ->lockForUpdate()->get();
        $payment = $active->first();

        if ($active->count() !== 1 || !$payment || $payment->status !== 'verified'
            || !$payment->is_simulation || !$payment->verified_at
            || $payment->amount !== $booking->total_price) {
            throw ValidationException::withMessages([
                'return' => 'Pembayaran sewa simulasi terverifikasi belum sesuai.',
            ]);
        }
    }

    public function store(Request $request, Booking $booking, LateFeeService $fees)
    {
        $this->ensureSimulation($request);
        $data = $request->validate([
            'condition' => ['required', 'in:good,damaged'],
            'notes' => ['required_if:condition,damaged', 'nullable', 'string', 'max:1000'],
            'confirm_return' => ['accepted'],
        ], [
            'notes.required_if' => 'Catatan kerusakan wajib diisi.',
            'confirm_return.accepted' => 'Konfirmasi penerimaan kendaraan wajib dicentang.',
        ]);

        DB::transaction(function () use ($request, $booking, $fees, $data) {
            // Urutan lock sama seperti serah terima: mobil, booking, pembayaran.
            $car = Car::query()->whereKey($booking->car_id)->lockForUpdate()->firstOrFail();
            $locked = Booking::query()->whereKey($booking->id)
                ->where('car_id', $car->id)->lockForUpdate()->firstOrFail();

            $now = now()->startOfSecond();
            if ($locked->status !== 'ongoing' || !$locked->picked_up_at
                || $now->lt($locked->picked_up_at) || $car->status !== 'rented'
                || $locked->carReturn()->exists()
                || $car->bookings()->where('status', 'ongoing')
                    ->where('id', '!=', $locked->id)->exists()) {
                throw ValidationException::withMessages([
                    'return' => 'Pesanan atau kendaraan tidak memenuhi syarat pengembalian.',
                ]);
            }

            $this->ensureVerifiedPayment($locked);
            $quote = $fees->calculate($locked, $now);

            $locked->carReturn()->create(array_merge($quote, [
                'returned_at' => $now,
                'condition' => $data['condition'],
                'notes' => $data['notes'] ?? null,
                'received_by' => $request->user()->id,
                'late_fee_status' => $quote['late_fee'] === '0.00' ? 'not_required' : 'pending',
            ]));

            $locked->update(['status' => 'completed']);
            $car->update(['status' => $data['condition'] === 'good' ? 'available' : 'maintenance']);
        }, 3);

        return redirect()->route('admin.returns.show', $booking)
            ->with('success', 'Pengembalian simulasi berhasil dicatat. Status kendaraan diperbarui.');
    }

    public function settle(Request $request, Booking $booking)
    {
        $this->ensureSimulation($request);
        $request->validate(['confirm_settlement' => ['accepted']]);

        DB::transaction(function () use ($request, $booking) {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'completed') {
                throw ValidationException::withMessages(['return' => 'Pengembalian belum selesai.']);
            }

            $this->ensureVerifiedPayment($locked);
            $returned = $locked->carReturn()->lockForUpdate()->firstOrFail();
            if ($returned->late_fee_status !== 'pending' || $returned->late_fee <= 0) {
                throw ValidationException::withMessages([
                    'return' => 'Denda tidak menunggu penyelesaian atau sudah diselesaikan.',
                ]);
            }

            $returned->update([
                'late_fee_status' => 'settled',
                'late_fee_settled_at' => now(),
                'late_fee_settled_by' => $request->user()->id,
            ]);
        }, 3);

        return redirect()->route('admin.returns.show', $booking)
            ->with('success', 'Denda ditandai diselesaikan dalam simulasi; tidak ada transaksi uang nyata.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\CarReturn;
use App\Models\Payment;
use App\Models\User;
use App\Services\ReportService;
use Carbon\CarbonImmutable;

class DashboardController extends Controller
{
    public function index()
    {
        $now = CarbonImmutable::now();
        $fleet = Car::query()->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');
        $bookingStatuses = Booking::query()->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $totalCars = (int) $fleet->sum();
        $totalBookings = (int) $bookingStatuses->sum();
        $totalCustomers = User::where('role', 'customer')->count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        $overdue = Booking::where('status', 'ongoing')->where('end_date', '<', $now)->count();
        $pendingFine = CarReturn::where('late_fee_status', 'pending')->sum('late_fee');

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = $now->startOfMonth()->subMonthsNoOverflow($i);
            $end = $start->addMonth();
            $verified = Payment::where('status', 'verified')
                ->where('verified_at', '>=', $start)->where('verified_at', '<', $end)
                ->where('verified_at', '<=', $now);

            $monthly[] = [
                'label' => $start->locale('id')->translatedFormat('M Y'),
                'bookings' => Booking::where('created_at', '>=', $start)
                    ->where('created_at', '<', $end)->where('created_at', '<=', $now)->count(),
                'simulation' => (clone $verified)->where('is_simulation', true)->sum('amount'),
                'non_simulation' => (clone $verified)->where('is_simulation', false)->sum('amount'),
                'settled_fine' => CarReturn::where('late_fee_status', 'settled')
                    ->where('late_fee_settled_at', '>=', $start)->where('late_fee_settled_at', '<', $end)
                    ->where('late_fee_settled_at', '<=', $now)->sum('late_fee'),
            ];
        }

        $recentBookings = Booking::with(['user', 'car'])->latest('id')->limit(5)->get();
        $statusLabels = ReportService::BOOKING_STATUSES;
        $current = $monthly[count($monthly) - 1];

        return response()->view('admin.dashboard', compact(
            'fleet', 'bookingStatuses', 'totalCars', 'totalBookings', 'totalCustomers',
            'pendingPayments', 'overdue', 'pendingFine', 'monthly', 'current',
            'recentBookings', 'statusLabels'
        ))->header('Cache-Control', 'private, no-store');
    }
}

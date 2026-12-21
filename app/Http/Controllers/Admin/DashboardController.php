<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCars = Car::count();

        $availableCars = Car::where(
            'status', 'available'
        )->count();

        $totalBookings = DB::table('bookings')->count();

        $totalCustomers = User::where(
            'role', 'customer'
        )->count();

        $recentBookings = DB::table('bookings')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'availableCars',
            'totalBookings',
            'totalCustomers',
            'recentBookings'
        ));
    }
}

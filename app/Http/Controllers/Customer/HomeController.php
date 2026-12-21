<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $cars = Car::with('category')
            ->where('status', 'available')
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('customer.home', compact('cars'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['search' => ['nullable', 'string', 'max:100']]);
        $search = trim($data['search'] ?? '');
        $query = User::where('role', 'customer')->withCount('bookings');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $customers = $query->latest('id')->paginate(15)->withQueryString();

        return response()->view('admin.customers.index', compact('customers', 'search'))
            ->header('Cache-Control', 'private, no-store');
    }
}

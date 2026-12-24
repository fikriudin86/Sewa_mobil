<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Customer\CarController as CustomerCarController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Middleware\CustomerMiddleware;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\HandoverController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CustomerController;

// Beranda pelanggan

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// Katalog mobil pelanggan

Route::get('/cars', [
    CustomerCarController::class,
    'index'
])->name('cars.index');


// Detail mobil pelanggan

Route::get('/cars/{car}', [
    CustomerCarController::class,
    'show'
])->name('cars.show');


// Pemeriksaan ketersediaan kendaraan

Route::post('/cars/{car}/availability', [
    CustomerCarController::class,
    'checkAvailability'
])->middleware('throttle:60,1')
  ->name('cars.availability');



Route::middleware([
    'auth',
    CustomerMiddleware::class
])->group(function () {

    Route::get('/cars/{car}/booking', [
        BookingController::class,
        'confirm'
    ])->name('bookings.confirm');

    Route::post('/cars/{car}/booking', [
        BookingController::class,
        'store'
    ])->middleware('throttle:10,1')
      ->name('bookings.store');

    Route::get('/bookings/{booking}/success', [
        BookingController::class,
        'success'
    ])->name('bookings.success');
    Route::get('/bookings', [
        BookingController::class,
        'index'
    ])->name('bookings.index');
    Route::get('/bookings/{booking}', [
        BookingController::class,
        'show'
    ])->name('bookings.show');
    Route::get('/bookings/{booking}/payment', [
        PaymentController::class,
        'show'
    ])->name('bookings.payment');
    // Pengiriman bukti pembayaran
    Route::post('/bookings/{booking}/payment', [
        PaymentController::class,
        'store'
    ])->middleware('throttle:5,1')
    ->name('bookings.payment.store');
});

// Login dan registrasi

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

});


// Logout

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');



// Halaman administrator

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

        // Laporan dan pelanggan (tahap 17)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/export', [ReportController::class, 'export'])
            ->middleware('throttle:15,1')->name('reports.export');
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

        // Pengelolaan pembayaran administrator
        Route::get('/payments', [
            AdminPaymentController::class,
            'index'
        ])->name('payments.index');

        // Detail pembayaran administrator
        Route::get('/payments/{payment}', [
            AdminPaymentController::class,
            'show'
        ])->name('payments.show');

        // Preview bukti pembayaran
        Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'proof'])
            ->name('payments.proof');

        // Verifikasi pembayaran
        Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])
            ->name('payments.verify');

        // Penolakan pembayaran
        Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])
            ->name('payments.reject');

        // Serah terima kendaraan (tahap 15)
        Route::get('/handovers', [HandoverController::class, 'index'])->name('handovers.index');
        Route::patch('/handovers/{booking}', [HandoverController::class, 'store'])->name('handovers.store');

        // Pengembalian dan denda (tahap 16)
        Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/{booking}', [ReturnController::class, 'show'])->name('returns.show');
        Route::patch('/returns/{booking}', [ReturnController::class, 'store'])->name('returns.store');
        Route::patch('/returns/{booking}/settle', [ReturnController::class, 'settle'])->name('returns.settle');

        // CRUD Kendaraan

        Route::resource('cars', CarController::class)
            ->except(['show']);

        // CRUD Kategori

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // Pengelolaan pesanan administrator

        Route::get('/bookings', [
            AdminBookingController::class,
            'index'
        ])->name('bookings.index');

        Route::get('/bookings/{booking}', [
            AdminBookingController::class,
            'show'
        ])->name('bookings.show');

        Route::patch('/bookings/{booking}/approve', [
            AdminBookingController::class,
            'approve'
        ])->name('bookings.approve');

        Route::patch('/bookings/{booking}/reject', [
            AdminBookingController::class,
            'reject'
        ])->name('bookings.reject');
        
    });

Route::middleware(['auth', CustomerMiddleware::class])->group(function () {
    Route::get('/profile', function () { return view('customer.profile'); })->name('profile.show');
    Route::patch('/profile', function (\Illuminate\Http\Request $request) {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20'],
        ]);
        $user->update($data);
        return redirect()->route('profile.show')->with('success', 'Profil berhasil disimpan.');
    })->name('profile.update');
});

<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - Laju</title>
    <link rel="stylesheet" href="{{ asset('assets/css/customer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/laju.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/laju-extra.css') }}">
    @stack('styles')
</head>
<body class="customer-app">
    <header class="customer-header">
        <div class="header-content">
            <a class="brand" href="{{ route('home') }}" aria-label="Laju, beranda"><span class="wordmark">laju.</span></a>
            <div class="header-heading">
                @if(request()->routeIs('home'))
                    <strong>Halo{{ auth()->check() ? ', '.str(auth()->user()->name)->before(' ') : '' }} 👋</strong>
                    <small>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</small>
                @else
                    <strong>@yield('title', 'Laju')</strong>
                @endif
            </div>
            <a class="header-action" href="{{ auth()->check() ? route('bookings.index') : route('login') }}" aria-label="{{ auth()->check() ? 'Riwayat pesanan' : 'Masuk' }}">
                <i class="bi {{ auth()->check() ? 'bi-clock-history' : 'bi-person' }}"></i>
            </a>
        </div>
    </header>
    <main class="main-content">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @yield('content')
    </main>
    <nav class="bottom-navigation" aria-label="Navigasi pelanggan">
        <div class="navigation-content">
            <a href="{{ route('home') }}" class="nav-item-custom {{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house-door"></i><span>Beranda</span></a>
            <a href="{{ route('cars.index') }}" class="nav-item-custom {{ request()->routeIs('cars.*') ? 'active' : '' }}"><i class="bi bi-car-front"></i><span>Mobil</span></a>
            <a href="{{ route('bookings.index') }}" class="nav-item-custom {{ request()->routeIs('bookings.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i><span>Riwayat</span></a>
            <a href="{{ auth()->check() ? route('profile.show') : route('login') }}" class="nav-item-custom {{ request()->routeIs('profile.*', 'login', 'register') ? 'active' : '' }}"><i class="bi bi-person"></i><span>Profil</span></a>
        </div>
    </nav>
    @include('partials.app-scripts')
    @stack('scripts')
</body>
</html>


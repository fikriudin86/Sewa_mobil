
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Beranda') - Sewa Mobil</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/customer.css') }}"
          rel="stylesheet">

    @stack('styles')
</head>

<body>

    <!-- Header -->
    <header class="customer-header">
        <div class="header-content">

            <a href="{{ route('home') }}" class="brand">
                <div class="brand-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>

                <span>Sewa Mobil</span>
            </a>

            <button type="button"
                    class="notification-button"
                    aria-label="Notifikasi"
                    disabled>
                <i class="bi bi-bell"></i>
            </button>

        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-navigation">

        <div class="navigation-content">

            <a href="{{ route('home') }}"
               class="nav-item-custom {{ request()->routeIs('home') ? 'active' : '' }}">

                <i class="bi bi-house-door-fill"></i>
                <span>Beranda</span>

            </a>

            <a href="{{ route('cars.index') }}"
               class="nav-item-custom {{ request()->routeIs('cars.*') ? 'active' : '' }}">

                <i class="bi bi-car-front"></i>
                <span>Mobil</span>

            </a>

            <a href="{{ route('bookings.index') }}"
            class="nav-item-custom {{ request()->routeIs('bookings.*') ? 'active' : '' }}">

                <i class="bi bi-clipboard-check"></i>

                <span>Pesanan</span>

            </a>

            
            @guest
            <a href="{{ route('login') }}"
                class="nav-item-custom">

                <i class="bi bi-person-circle"></i>
                <span>Masuk</span>
            </a>
            @else
            <form action="{{ route('logout') }}"
                method="POST">
                @csrf
                    <button type="submit"
                        class="nav-item-custom w-100 border-0 bg-transparent">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
            </form>
            @endguest


        </div>

    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

    <script src="{{ asset('assets/js/booking.js') }}"></script>
</body>
</html>

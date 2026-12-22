<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - Admin Sewa Mobil</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link href="{{ asset('assets/css/admin.css') }}"
          rel="stylesheet">

    <link href="{{ asset('assets/css/handover.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/returns.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/reports.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin-workflow.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>

    <aside class="admin-sidebar" id="sidebar">

        <a href="{{ route('admin.dashboard') }}"
           class="admin-brand">

            <div class="brand-icon">
                <i class="bi bi-car-front-fill"></i>
            </div>

            <div>
                <strong>Sewa Mobil</strong>
                <small>Administrator</small>
            </div>

        </a>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.cars.index') }}"
             class="sidebar-link {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}">
                <i class="bi bi-car-front"></i>
                <span>Data Mobil</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
            class="sidebar-link
                    {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-layers"></i>
                    <span>Kategori</span>
            </a>


           <a href="{{ route('admin.bookings.index') }}"
            class="sidebar-link
                    {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">

                <i class="bi bi-clipboard-check"></i>

                <span>Pesanan</span>

            </a>

            <a href="{{ route('admin.payments.index') }}"
            class="sidebar-link
                    {{ request()->routeIs('admin.payments.*')
                        ? 'active'
                        : '' }}">

                <i class="bi bi-wallet2"></i>

                <span>Pembayaran</span>

            </a>

            <a href="{{ route('admin.handovers.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.handovers.*') ? 'active' : '' }}">
                <i class="bi bi-key"></i>
                <span>Serah Terima</span>
            </a>

            <a href="{{ route('admin.customers.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Pelanggan</span>
            </a>

            <a href="{{ route('admin.returns.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-return-left"></i>
                <span>Pengembalian</span>
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i>
                <span>Laporan</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="sidebar-link logout-button">

                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>

                </button>

            </form>

        </div>

    </aside>

    <div class="admin-wrapper">

        <header class="admin-header">

            <div class="d-flex align-items-center gap-3">

                <button type="button"
                        class="menu-toggle"
                        aria-label="Buka menu"
                        onclick="toggleSidebar()">

                    <i class="bi bi-list"></i>

                </button>

                <strong>@yield('title', 'Dashboard')</strong>

            </div>

            <div class="admin-profile">

                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator</small>
                </div>

            </div>

        </header>

        <main class="admin-content{{ request()->routeIs('admin.payments.*', 'admin.handovers.*', 'admin.customers.*', 'admin.returns.*', 'admin.reports.*') ? ' admin-workflow' : '' }}">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

    <div class="sidebar-overlay"
         id="sidebarOverlay"
         onclick="toggleSidebar()">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar')
                .classList.toggle('show');

            document.getElementById('sidebarOverlay')
                .classList.toggle('show');
        }
    </script>

    @stack('scripts')

</body>
</html>

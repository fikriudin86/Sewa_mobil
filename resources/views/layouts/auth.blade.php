
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Laju</title>
    <link rel="stylesheet" href="{{ asset('assets/css/customer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/laju.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/laju-extra.css') }}">
    @stack('styles')
</head>

<body class="auth-body">

    <header class="customer-header">
        <div class="header-content">
            <a href="{{ route('home') }}" class="brand">

                <div class="brand-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>

                <span class="wordmark">laju.</span>

            </a>
        </div>
    </header>

    <main class="auth-container">

        @yield('content')

    </main>

    @include('partials.app-scripts')

    @stack('scripts')

</body>
</html>


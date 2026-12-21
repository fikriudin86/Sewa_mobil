
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Sewa Mobil</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link href="{{ asset('assets/css/customer.css') }}"
          rel="stylesheet">

    <link href="{{ asset('assets/css/auth.css') }}"
          rel="stylesheet">
</head>

<body class="auth-body">

    <header class="customer-header">
        <div class="header-content">
            <a href="{{ route('home') }}" class="brand">

                <div class="brand-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>

                <span>Sewa Mobil</span>

            </a>
        </div>
    </header>

    <main class="auth-container">

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>
</html>

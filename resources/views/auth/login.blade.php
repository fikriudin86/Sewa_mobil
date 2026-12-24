
@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="auth-card">

    <div class="auth-logo">
        <i class="bi bi-car-front-fill"></i>
    </div>

    <div class="section-label mb-2">
        Selamat datang
    </div>

    <h1 class="auth-title">
        Masuk ke akun
    </h1>

    <p class="text-muted-custom mb-4">
        Masuk untuk melanjutkan perjalananmu.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label for="email" class="field-label">
                Alamat email
            </label>

            <input type="email"
                   name="email"
                   id="email"
                   class="form-control"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}"
                   autocomplete="email"
                   required>

        </div>

        <div class="mb-4">

            <label for="password" class="field-label">
                Password
            </label>

            <div class="password-wrapper">

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       autocomplete="current-password"
                       required>

                <button type="button"
                        class="password-toggle"
                        aria-label="Tampilkan atau sembunyikan password"
                        onclick="togglePassword()">

                    <i class="bi bi-eye" id="eyeIcon"></i>

                </button>

            </div>

        </div>

        <button type="submit"
                class="btn btn-primary-custom w-100">

            Masuk
            <i class="bi bi-arrow-right ms-2"></i>

        </button>

    </form>

    <div class="auth-footer mt-4">

        Belum punya akun?

        <a href="{{ route('register') }}" class="auth-link">
            Daftar
        </a>

    </div>

    <hr>

    <div class="text-center">

        <a href="{{ route('home') }}"
           class="auth-link small">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke beranda

        </a>

    </div>

</div>

@endsection

@push('scripts')

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            password.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>

@endpush


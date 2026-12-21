
@extends('layouts.auth')

@section('title', 'Registrasi')

@section('content')

<div class="auth-card">

    <div class="section-label mb-2">
        Mulai perjalanan
    </div>

    <h1 class="auth-title">
        Buat akun baru
    </h1>

    <p class="text-muted-custom mb-4">
        Daftar untuk memesan mobil pilihanmu.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label for="name" class="field-label">
                Nama lengkap
            </label>

            <input type="text"
                   name="name"
                   id="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama lengkap"
                   required>
        </div>

        <div class="mb-3">
            <label for="email" class="field-label">
                Alamat email
            </label>

            <input type="email"
                   name="email"
                   id="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email"
                   required>
        </div>

        <div class="mb-3">
            <label for="phone" class="field-label">
                Nomor telepon
            </label>

            <input type="tel"
                   name="phone"
                   id="phone"
                   class="form-control"
                   value="{{ old('phone') }}"
                   placeholder="08xxxxxxxxxx"
                   required>
        </div>

        <div class="mb-3">
            <label for="password" class="field-label">
                Password
            </label>

            <input type="password"
                   name="password"
                   id="password"
                   class="form-control"
                   placeholder="Minimal 8 karakter"
                   minlength="8"
                   autocomplete="new-password"
                   required>
        </div>

        <div class="mb-4">
            <label for="password_confirmation"
                   class="field-label">

                Konfirmasi password

            </label>

            <input type="password"
                   name="password_confirmation"
                   id="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password"
                   minlength="8"
                   autocomplete="new-password"
                   required>
        </div>

        <button type="submit"
                class="btn btn-primary-custom w-100">

            Daftar sekarang
            <i class="bi bi-arrow-right ms-2"></i>

        </button>

    </form>

    <div class="auth-footer mt-4">

        Sudah punya akun?

        <a href="{{ route('login') }}" class="auth-link">
            Masuk
        </a>

    </div>

</div>

@endsection

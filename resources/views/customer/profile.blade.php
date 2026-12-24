@extends('layouts.customer')
@section('title', 'Profil saya')
@section('content')
<section class="profile-card custom-card">
    <div class="profile-avatar"><i class="bi bi-person"></i></div>
    <h1 class="section-title">{{ auth()->user()->name }}</h1>
    <p class="text-muted-custom">Informasi akun pelanggan</p>
    @if($errors->any()) <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div> @endif
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')
        <div class="mb-3"><label class="field-label" for="name">Nama lengkap</label><input class="form-control" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255"></div>
        <div class="mb-3"><label class="field-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255"></div>
        <div class="mb-3"><label class="field-label" for="phone">Nomor WhatsApp</label><input class="form-control" type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required maxlength="20"></div>
        <button class="btn btn-primary-custom" type="submit">Simpan profil</button>
    </form>
    <hr>
    <button class="btn btn-outline-custom mb-3" type="button" data-install><i class="bi bi-download"></i> Instal aplikasi Laju</button>
    <p data-install-help hidden>Untuk memasang Laju, gunakan menu Instal aplikasi di browser. Di Safari, pilih Bagikan lalu Tambahkan ke Layar Utama.</p>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-custom" type="submit">Keluar</button></form>
</section>
@endsection


@extends('layouts.customer')
@section('title', 'Beranda')
@section('content')
<div class="laju-home">
    <section class="laju-invitation">
        <div class="location-pill"><i class="bi bi-geo-alt"></i> Bandung</div>
        <h1>Ke mana pun,<br>lebih leluasa.</h1>
        <p>Pilih mobil yang pas. Nikmati perjalanan dengan biaya transparan.</p>
    </section>
    <section class="laju-search" id="pencarian">
        <h2>Rencanakan perjalanan</h2>
        @if($errors->any())
            <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        <form action="{{ route('cars.index') }}" method="GET">
            <input type="hidden" name="pickup_location" value="Lajur Dago, Bandung">
            <div class="laju-period">
                <div><label for="start_date">Mulai sewa</label><input type="datetime-local" name="start_date" id="start_date" value="{{ request('start_date') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required></div>
                <div><label for="end_date">Kembali</label><input type="datetime-local" name="end_date" id="end_date" value="{{ request('end_date') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required></div>
            </div>
            <button class="btn btn-primary-custom w-100" type="submit"><i class="bi bi-search me-2"></i> Temukan mobil</button>
        </form>
    </section>
    <div class="laju-benefits" aria-label="Layanan">
        <div><i class="bi bi-shield-check"></i><span>Armada terawat</span></div>
        <div><i class="bi bi-receipt"></i><span>Biaya transparan</span></div>
        <div><i class="bi bi-key"></i><span>Lepas kunci</span></div>
    </div>
    <section class="laju-featured">
        <div class="laju-section-heading"><h2>Pilihan untuk Anda</h2><a href="{{ route('cars.index') }}">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
        <div class="laju-car-grid">
            @forelse($cars as $car)
                @include('customer.cars.card', ['car' => $car])
            @empty
                <div class="custom-card">Belum ada mobil tersedia saat ini.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection


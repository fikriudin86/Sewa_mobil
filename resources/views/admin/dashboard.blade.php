
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!-- Welcome Banner -->

<div class="welcome-banner">

    <div>

        <div class="section-label mb-2">
            PANEL ADMINISTRATOR
        </div>

        <h1 class="page-title">
            Selamat datang, {{ auth()->user()->name }}!
        </h1>

        <p class="text-muted-custom mb-0">
            Kelola kendaraan, pesanan, dan aktivitas
            penyewaan mobil dalam satu tempat.
        </p>

    </div>

    <i class="bi bi-car-front-fill welcome-icon"></i>

</div>

<!-- Statistik -->

<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-car-front-fill"></i>
            </div>

            <div class="stat-label">
                Total Mobil
            </div>

            <h2 class="stat-value">
                {{ $totalCars }}
            </h2>

        </div>

    </div>

    <div class="col-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>

            <div class="stat-label">
                Mobil Tersedia
            </div>

            <h2 class="stat-value">
                {{ $availableCars }}
            </h2>

        </div>

    </div>

    <div class="col-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div class="stat-label">
                Total Pesanan
            </div>

            <h2 class="stat-value">
                {{ $totalBookings }}
            </h2>

        </div>

    </div>

    <div class="col-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <div class="stat-label">
                Total Pelanggan
            </div>

            <h2 class="stat-value">
                {{ $totalCustomers }}
            </h2>

        </div>

    </div>

</div>

<!-- Ketersediaan Armada -->

<div class="admin-panel mb-4">

    <h2 class="panel-title">
        Ketersediaan Armada
    </h2>

    <p class="text-muted-custom">
        Ringkasan status kendaraan rental.
    </p>

    @php
        $availablePercentage = $totalCars > 0
            ? ($availableCars / $totalCars) * 100
            : 0;
    @endphp

    <div class="d-flex justify-content-between mb-2">

        <strong>Mobil tersedia</strong>

        <strong>
            {{ number_format($availablePercentage, 0) }}%
        </strong>

    </div>

    <div class="progress mb-3">

        <div class="progress-bar"
             role="progressbar"
             aria-label="Persentase mobil tersedia"
             aria-valuenow="{{ $availablePercentage }}"
             aria-valuemin="0"
             aria-valuemax="100"
             style="width: {{ $availablePercentage }}%">
        </div>

    </div>

    <div class="d-flex flex-wrap gap-4">

        <span>
            <i class="bi bi-circle-fill text-success me-1"></i>
            {{ $availableCars }} tersedia
        </span>

        <span>
            <i class="bi bi-circle-fill text-secondary me-1"></i>
            {{ $totalCars - $availableCars }} tidak tersedia
        </span>

    </div>

</div>

<!-- Pesanan Terbaru -->

<div class="admin-panel">

    <h2 class="panel-title">
        Pesanan Terbaru
    </h2>

    <p class="text-muted-custom">
        Daftar aktivitas pemesanan terakhir.
    </p>

    @if($recentBookings->isEmpty())

        <div class="empty-state">

            <i class="bi bi-clipboard-x"></i>

            <strong>Belum ada pesanan</strong>

            <p class="mt-2 mb-0">
                Pesanan pelanggan akan muncul di sini.
            </p>

        </div>

    @else

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pesanan</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($recentBookings as $booking)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $booking->id }}</td>
                            <td>
                                {{ $booking->created_at ?? '-' }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

</div>

@endsection


@extends('layouts.customer')

@section('title', $car->name)

@section('content')

<div class="catalog-page">

    <a href="{{ route('cars.index') }}"
       class="catalog-back-link">

        <i class="bi bi-arrow-left"></i>

        Kembali ke Katalog

    </a>

    <div class="car-detail-image-box">

        @if($car->image_url)

            <img src="{{ $car->image_url }}"
                 alt="{{ $car->name }}"
                 class="car-detail-image">

        @else

            <div class="car-detail-placeholder">

                <i class="bi bi-car-front-fill"></i>

            </div>

        @endif

    </div>

    <div class="car-detail-panel">

        <div class="d-flex justify-content-between
                    align-items-center mb-3">

            <span class="catalog-category">

                {{ $car->category->name ?? 'Mobil' }}

            </span>

            @if($car->status === 'available')

                <span class="detail-status available">
                    Tersedia
                </span>

            @elseif($car->status === 'rented')

                <span class="detail-status unavailable">
                    Sedang Disewa
                </span>

            @else

                <span class="detail-status unavailable">
                    Dalam Perawatan
                </span>

            @endif

        </div>

        <h1 class="car-detail-title">

            {{ $car->name }}

        </h1>

        <div class="car-detail-spec-grid">

            <div class="car-detail-spec">

                <i class="bi bi-people-fill"></i>

                <small>Kapasitas</small>

                <strong>
                    {{ $car->seats }} Kursi
                </strong>

            </div>

            <div class="car-detail-spec">

                <i class="bi bi-gear-fill"></i>

                <small>Transmisi</small>

                <strong>
                    {{ $car->transmission === 'automatic' ? 'Matic' : 'Manual' }}
                </strong>

            </div>

            <div class="car-detail-spec">

                <i class="bi bi-car-front-fill"></i>

                <small>Kategori</small>

                <strong>
                    {{ $car->category->name ?? '-' }}
                </strong>

            </div>

        </div>

        <h2 class="car-detail-section-title">

            Informasi Kendaraan

        </h2>

        <p class="car-detail-description">

            {{ $car->name }} merupakan kendaraan
            dengan kapasitas {{ $car->seats }} penumpang
            dan menggunakan transmisi
            {{ strtolower($car->transmission) }}.

        </p>

        <hr>

        <div class="car-detail-price">

            <small>Harga sewa per hari</small>

            <h2>

                Rp{{ number_format(
                    $car->price_per_day,
                    0,
                    ',',
                    '.'
                ) }}

            </h2>

        </div>

        
        @if($car->status === 'available')

            @include('customer.cars.booking-form')

        @else

            <button type="button"
                    class="catalog-button w-100 mt-3"
                    disabled>

                <i class="bi bi-calendar-x"></i>

                Mobil Tidak Tersedia

            </button>

        @endif


    </div>

</div>

@endsection

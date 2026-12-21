
@extends('layouts.customer')

@section('title', 'Beranda')

@section('content')

    <!-- Hero Section -->
    <section class="hero-card">

        <div class="row align-items-center">

            <div class="col-md-6">

                <div class="section-label">
                    Rental Lepas Kunci / Bandung
                </div>

                <h1 class="hero-title">
                    Sewa Mobil
                </h1>

                <p class="hero-description">
                    Pilih mobil untuk agenda harian atau
                    liburanmu. Perjalanan lebih nyaman,
                    mudah, dan fleksibel.
                </p>

                <a href="#pencarian"
                   class="btn btn-primary-custom">

                    Mulai perjalanan
                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

            <div class="col-md-6">

                @if(file_exists(public_path('assets/images/cars/avanza.png')))

                    <img src="{{ asset('assets/images/cars/avanza.png') }}"
                         alt="Toyota Avanza"
                         class="hero-image">

                @else

                    <div class="hero-placeholder">
                        <i class="bi bi-car-front-fill"></i>
                    </div>

                @endif

            </div>

        </div>

    </section>

    <!-- Search Section -->
    <section class="custom-card search-card"
             id="pencarian">

        <div class="section-label mb-2">
            Rencana perjalanan
        </div>

        <h2 class="section-title">
            Rencanakan perjalanan
        </h2>

        <p class="text-muted-custom mb-4">
            Tentukan lokasi dan jadwal penyewaan mobil.
        </p>


        @if($errors->any())

            <div class="alert alert-danger">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        <form action="{{ route('cars.index') }}"
              method="GET">

            <div class="row g-3">

                <div class="col-md-4">

                    <label for="pickup_location"
                           class="field-label">

                        <i class="bi bi-geo-alt me-1"></i>
                        Lokasi pengambilan

                    </label>

                    <select name="pickup_location"
                            id="pickup_location"
                            class="form-select"
                            required>

                        <option value="Lajur Dago, Bandung">
                            Lajur Dago, Bandung
                        </option>

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="start_date"
                           class="field-label">

                        <i class="bi bi-calendar3 me-1"></i>
                        Tanggal pengambilan

                    </label>

                    <input type="datetime-local"
                           name="start_date"
                           id="start_date"
                           class="form-control"
                           value="{{ request('start_date') }}"
                           required>

                </div>

                <div class="col-md-4">

                    <label for="end_date"
                           class="field-label">

                        <i class="bi bi-calendar-check me-1"></i>
                        Tanggal pengembalian

                    </label>

                    <input type="datetime-local"
                           name="end_date"
                           id="end_date"
                           class="form-control"
                           value="{{ request('end_date') }}"
                           required>

                </div>

                <div class="col-12">

                    <button type="submit"
                            class="btn btn-primary-custom w-100">

                        <i class="bi bi-search me-2"></i>
                        Cari mobil
                        <i class="bi bi-arrow-right ms-2"></i>

                    </button>

                </div>

            </div>

        </form>

    </section>

    <!-- Car List -->
    <section class="mt-4" id="mobil">

        <div class="section-label mb-2">
            Armada pilihan
        </div>

        <div class="d-flex justify-content-between
                    align-items-center mb-3">

            <div>

                <h2 class="section-title">
                    Mobil tersedia
                </h2>

                <p class="text-muted-custom mb-0">
                    Temukan mobil sesuai kebutuhanmu.
                </p>

            </div>

            <span class="status-available">
                {{ $cars->count() }} unit
            </span>

        </div>

        <div class="row g-3">

            @forelse($cars as $car)

                <div class="col-12 col-sm-6 col-lg-4">

                    <article class="car-card">


                        <div class="car-image-wrapper">

                            @if($car->image_url)

                                <img src="{{ $car->image_url }}"
                                    alt="{{ $car->name }}"
                                    class="car-image">

                            @else

                                <i class="bi bi-car-front-fill car-placeholder">
                                </i>

                            @endif

                        </div>


                        <div class="car-body">

                            <div class="d-flex
                                        justify-content-between
                                        align-items-start gap-2">

                                <div>

                                    <h3 class="car-name">
                                        {{ $car->name }}
                                    </h3>

                                    <div class="text-muted-custom">
                                         {{ $car->category->name ?? 'Mobil' }}
                                    </div>

                                </div>

                                <span class="status-available">
                                    Tersedia
                                </span>

                            </div>

                            <div class="car-specs">

                                <span>
                                    <i class="bi bi-people me-1"></i>
                                    {{ $car->seats }} Kursi
                                </span>

                                <span>
                                    <i class="bi bi-gear me-1"></i>

                                    {{ $car->transmission === 'automatic'
                                        ? 'Otomatis'
                                        : 'Manual' }}
                                </span>

                            </div>

                            <hr>

                            <div class="car-price">

                                Rp{{ number_format($car->price_per_day, 0, ',', '.') }}

                                <span class="text-muted-custom fw-normal">
                                    / hari
                                </span>

                            </div>

                            
                        <a href="{{ route('cars.show', $car) }}"
                        class="btn btn-outline-custom w-100 mt-3">

                            Pilih mobil
                            <i class="bi bi-arrow-right ms-2"></i>

                        </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12">

                    <div class="custom-card text-center">

                        <i class="bi bi-car-front fs-1"></i>

                        <h5 class="mt-3">
                            Belum ada mobil tersedia
                        </h5>

                        <p class="text-muted-custom">
                            Silakan periksa kembali nanti.
                        </p>

                    </div>

                </div>


            @endforelse

        </div>

        <!-- Tombol Lihat Semua Mobil -->
        <div class="text-center mt-4">

            <a href="{{ route('cars.index') }}"
               class="btn btn-outline-custom px-4">

                Lihat Semua Mobil
                <i class="bi bi-arrow-right ms-2"></i>

            </a>

        </div>

    </section>

@endsection
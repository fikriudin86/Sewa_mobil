
@extends('layouts.customer')

@section('title', 'Katalog Mobil')

@section('content')

<div class="catalog-page">

    <div class="catalog-heading">

        <div class="catalog-eyebrow">
            ARMADA KENDARAAN
        </div>

        <h1>Temukan mobil pilihanmu.</h1>

        <p>
            Pilih kendaraan yang sesuai dengan
            kebutuhan perjalananmu.
        </p>

    </div>

    <!-- Form pencarian dan filter -->
     
    min="{{ now()->format('Y-m-d\TH:i') }}"
    <form action="{{ route('cars.index') }}"
          method="GET"
          class="catalog-filter">

            @if(request()->filled('start_date') &&
                request()->filled('end_date'))

                <input type="hidden"
                    name="start_date"
                    value="{{ request('start_date') }}">

                <input type="hidden"
                    name="end_date"
                    value="{{ request('end_date') }}">

                <input type="hidden"
                    name="pickup_location"
                    value="{{ request('pickup_location', 'Lajur Dago, Bandung') }}">

                <div class="catalog-schedule-info mb-3">

                    <strong>
                        <i class="bi bi-calendar-check me-1"></i>
                        Jadwal Penyewaan
                    </strong>

                    <div class="mt-2">

                        Pengambilan:
                        {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y H:i') }}

                    </div>

                    <div>

                        Pengembalian:
                        {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y H:i') }}

                    </div>

                    <a href="{{ route('home') }}#pencarian"
                    class="d-inline-block mt-2">

                        Ubah Jadwal

                    </a>

                </div>

            @endif


        <div class="catalog-search">

            <i class="bi bi-search"></i>

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama mobil...">

            <button type="submit">
                Cari
            </button>

        </div>

        <div class="row g-2 mt-2">

            <div class="col-6">

                <label class="catalog-filter-label">
                    Kategori
                </label>

                <select name="category_id"
                        class="form-select">

                    <option value="">
                        Semua Kategori
                    </option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-6">

                <label class="catalog-filter-label">
                    Transmisi
                </label>

                <select name="transmission"
                        class="form-select">

                    <option value="">
                        Semua Transmisi
                    </option>

                    <option value="automatic"
                        @selected(request('transmission') === 'automatic')>

                        Automatic

                    </option>

                    <option value="manual"
                        @selected(request('transmission') === 'manual')>

                        Manual

                    </option>

                </select>

            </div>

            <div class="col-6">

                <label class="catalog-filter-label">
                    Kapasitas
                </label>

                <select name="seats"
                        class="form-select">

                    <option value="">
                        Semua Kapasitas
                    </option>

                    <option value="4"
                        @selected(request('seats') == 4)>
                        Minimal 4 Kursi
                    </option>

                    <option value="5"
                        @selected(request('seats') == 5)>
                        Minimal 5 Kursi
                    </option>

                    <option value="7"
                        @selected(request('seats') == 7)>
                        Minimal 7 Kursi
                    </option>

                    <option value="8"
                        @selected(request('seats') == 8)>
                        Minimal 8 Kursi
                    </option>

                </select>

            </div>

            <div class="col-6">

                <label class="catalog-filter-label">
                    Urutkan
                </label>

                <select name="sort"
                        class="form-select">

                    <option value="latest"
                        @selected(request('sort', 'latest') === 'latest')>

                        Terbaru

                    </option>

                    <option value="price_low"
                        @selected(request('sort') === 'price_low')>

                        Harga Terendah

                    </option>

                    <option value="price_high"
                        @selected(request('sort') === 'price_high')>

                        Harga Tertinggi

                    </option>

                    <option value="name"
                        @selected(request('sort') === 'name')>

                        Nama A-Z

                    </option>

                </select>

            </div>

        </div>

        <div class="d-flex gap-2 mt-3">

            <a href="{{ route('cars.index') }}"
               class="catalog-reset-button">

                Reset

            </a>

            <button type="submit"
                    class="catalog-button flex-grow-1">

                <i class="bi bi-sliders"></i>

                Terapkan Filter

            </button>

        </div>

    </form>

    <!-- Navigasi kategori -->

    <div class="catalog-category-list">

        <a href="{{ route('cars.index', request()->except(['category_id', 'page'])) }}"
           class="catalog-category-chip {{ !request('category_id') ? 'active' : '' }}">

            Semua

        </a>

        @foreach($categories as $category)

            <a href="{{ route('cars.index', array_merge(request()->except('page'), ['category_id' => $category->id])) }}"
               class="catalog-category-chip {{ request('category_id') == $category->id ? 'active' : '' }}">

                {{ $category->name }}

            </a>

        @endforeach

    </div>

    <!-- Hasil pencarian -->

    <div class="catalog-result-heading">

        <strong>
            {{ $cars->total() }} Mobil ditemukan
        </strong>

        <small>
            Armada tersedia
        </small>

    </div>

    <!-- Daftar mobil -->

    @if($cars->count())

        <div class="catalog-grid">

            @foreach($cars as $car)

                @include('customer.cars.card', [
                    'car' => $car
                ])

            @endforeach

        </div>

        <div class="catalog-pagination">

            {{ $cars->links('pagination::bootstrap-5') }}

        </div>


    @else

        <div class="catalog-empty">

            <div class="catalog-empty-icon">

                <i class="bi bi-search"></i>

                <span>
                    <i class="bi bi-x-lg"></i>
                </span>

            </div>

            <div class="catalog-empty-label">
                0 KENDARAAN DITEMUKAN
            </div>

            @if($cars->total() > 0)

                <h3>Halaman tidak tersedia</h3>

                <p>
                    Silakan kembali ke halaman pertama.
                </p>

            @elseif(request()->filled('start_date') &&
                request()->filled('end_date'))

                <h3>Kendaraan tidak tersedia</h3>

                <p>
                    Tidak ada kendaraan yang sesuai dengan
                    jadwal penyewaan dan filter yang dipilih.
                    Silakan ubah jadwal atau filter pencarian.
                </p>

                <h3>Mobil tidak ditemukan</h3>

                <p>
                    Maaf, kendaraan dengan kata kunci
                    <strong>"{{ request('search') }}"</strong>
                    tidak ditemukan atau sedang tidak tersedia.
                </p>

            @elseif(request()->filled('category_id'))

                <h3>Kendaraan tidak tersedia</h3>

                <p>
                    Tidak ada kendaraan tersedia pada kategori
                    dan filter yang kamu pilih.
                    Silakan pilih kategori lain.
                </p>

            @elseif(request()->filled('transmission') ||
                    request()->filled('seats'))

                <h3>Tidak ada mobil yang sesuai</h3>

                <p>
                    Maaf, belum ada kendaraan yang sesuai
                    dengan spesifikasi yang kamu pilih.
                    Silakan ubah filter pencarian.
                </p>

            @else

                <h3>Belum ada mobil tersedia</h3>

                <p>
                    Saat ini belum ada kendaraan yang tersedia.
                    Silakan periksa kembali nanti.
                </p>

            @endif

            <div class="catalog-empty-actions">

                <a href="{{ route('cars.index') }}"
                class="catalog-button">

                    <i class="bi bi-arrow-clockwise"></i>
                    Reset Filter

                </a>

                <a href="{{ route('home') }}"
                class="catalog-empty-home">

                    <i class="bi bi-house-door"></i>
                    Kembali ke Beranda

                </a>

            </div>

        </div>

    @endif


</div>

@endsection

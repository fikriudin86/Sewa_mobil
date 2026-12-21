
@extends('layouts.customer')

@section('title', 'Konfirmasi Pemesanan')

@section('content')

<div class="booking-page">

    <a href="{{ route('cars.show', [
            'car' => $car->id,
            'start_date' => $start->format('Y-m-d\TH:i'),
            'end_date' => $end->format('Y-m-d\TH:i'),
            'pickup_location' => $pickupLocation
        ]) }}"
       class="booking-back">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Detail Mobil

    </a>

    <div class="section-label mt-4 mb-2">
        Ringkasan Penyewaan
    </div>

    <h1 class="booking-page-title">
        Konfirmasi pesananmu
    </h1>

    <p class="text-muted-custom mb-4">
        Periksa kembali informasi penyewaan
        sebelum membuat pemesanan.
    </p>

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    <!-- Informasi Kendaraan -->

    <div class="custom-card mb-3">

        <div class="booking-car-info">

            <div class="booking-car-image">

                @if($car->image_url)

                    <img src="{{ $car->image_url }}"
                         alt="{{ $car->name }}">

                @else

                    <i class="bi bi-car-front-fill"></i>

                @endif

            </div>

            <div>

                <div class="section-label mb-1">

                    {{ $car->category->name ?? 'Mobil' }}

                </div>

                <h3 class="booking-car-name">
                    {{ $car->name }}
                </h3>

                <div class="text-muted-custom">

                    {{ $car->seats }} Kursi

                    &bull;

                    {{ $car->transmission === 'automatic'
                        ? 'Otomatis'
                        : 'Manual' }}

                </div>

                <div class="booking-car-price mt-2">

                    Rp{{ number_format(
                        $car->price_per_day, 0, ',', '.'
                    ) }} / hari

                </div>

            </div>

        </div>

    </div>

    <!-- Informasi Pelanggan -->

    <div class="custom-card mb-3">

        <h2 class="booking-card-title">
            Informasi Pelanggan
        </h2>

        <div class="booking-detail-row">

            <i class="bi bi-person"></i>

            <div>

                <small>Nama pelanggan</small>

                <strong>{{ auth()->user()->name }}</strong>

            </div>

        </div>

        <div class="booking-detail-row">

            <i class="bi bi-envelope"></i>

            <div>

                <small>Email</small>

                <strong>{{ auth()->user()->email }}</strong>

            </div>

        </div>

        <div class="booking-detail-row">

            <i class="bi bi-telephone"></i>

            <div>

                <small>Nomor telepon</small>

                <strong>
                    {{ auth()->user()->phone ?? '-' }}
                </strong>

            </div>

        </div>

    </div>

    <!-- Detail Jadwal -->

    <div class="custom-card mb-3">

        <h2 class="booking-card-title">
            Detail Penyewaan
        </h2>

        <div class="booking-detail-row">

            <i class="bi bi-geo-alt"></i>

            <div>

                <small>Lokasi pengambilan</small>

                <strong>{{ $pickupLocation }}</strong>

            </div>

        </div>

        <div class="booking-detail-row">

            <i class="bi bi-calendar3"></i>

            <div>

                <small>Tanggal pengambilan</small>

                <strong>
                    {{ $start->format('d/m/Y H:i') }} WIB
                </strong>

            </div>

        </div>

        <div class="booking-detail-row">

            <i class="bi bi-calendar-check"></i>

            <div>

                <small>Tanggal pengembalian</small>

                <strong>
                    {{ $end->format('d/m/Y H:i') }} WIB
                </strong>

            </div>

        </div>

    </div>

    <!-- Rincian Biaya -->

    <div class="custom-card mb-3">

        <h2 class="booking-card-title">
            Rincian Pembayaran
        </h2>

        <div class="booking-summary-row">

            <span>Harga sewa per hari</span>

            <strong>

                Rp{{ number_format(
                    $car->price_per_day, 0, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="booking-summary-row">

            <span>Durasi penyewaan</span>

            <strong>{{ $duration }} hari</strong>

        </div>

        <hr>

        <div class="booking-summary-row">

            <strong>Total biaya sewa</strong>

            <strong class="booking-total">

                Rp{{ number_format(
                    $totalPrice, 0, ',', '.'
                ) }}

            </strong>

        </div>

    </div>

    <div class="booking-notice mb-3">

        <i class="bi bi-info-circle"></i>

        <div>
            Pemesanan akan diperiksa oleh administrator.
            Kamu dapat melanjutkan pembayaran setelah
            pesanan disetujui.
        </div>

    </div>

    <!-- Form Konfirmasi -->

    <form action="{{ route('bookings.store', $car) }}"
          method="POST"
          id="confirmBookingForm">

        @csrf

        <input type="hidden"
               name="pickup_location"
               value="{{ $pickupLocation }}">

        <input type="hidden"
               name="start_date"
               value="{{ $start->format('Y-m-d\TH:i') }}">

        <input type="hidden"
               name="end_date"
               value="{{ $end->format('Y-m-d\TH:i') }}">

        <button type="submit"
                id="confirmBookingButton"
                class="catalog-button w-100">

            <i class="bi bi-check-circle"></i>

            Konfirmasi Pemesanan

        </button>

    </form>

</div>

<script>
document.getElementById('confirmBookingForm')
    .addEventListener('submit', function () {

        const button = document.getElementById(
            'confirmBookingButton'
        );

        button.disabled = true;

        button.textContent = 'Memproses pemesanan...';

    });
</script>

@endsection

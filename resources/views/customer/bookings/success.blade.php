
@extends('layouts.customer')

@section('title', 'Pemesanan Berhasil')

@section('content')

<div class="booking-page">

    <div class="custom-card booking-success-card">

        <div class="booking-success-icon">

            <i class="bi bi-check-lg"></i>

        </div>

        <div class="section-label mb-2">
            Pemesanan Berhasil
        </div>

        <h1 class="booking-page-title">

            Terima kasih,
            {{ auth()->user()->name }}!

        </h1>

        <p class="text-muted-custom">

            Pesanan kendaraanmu telah berhasil dibuat.
            Silakan menunggu persetujuan administrator.

        </p>

        <div class="booking-code-box">

            <small>Kode Pemesanan</small>

            <strong>
                {{ $booking->booking_code }}
            </strong>

        </div>

        <span class="booking-pending-badge">

            <i class="bi bi-clock-history"></i>

            Menunggu Persetujuan

        </span>

        <div class="booking-success-details mt-4">

            <div class="booking-summary-row">

                <span>Kendaraan</span>

                <strong>
                    {{ $booking->car->name ?? 'Mobil' }}
                </strong>

            </div>

            <div class="booking-summary-row">

                <span>Pengambilan</span>

                <strong>

                    {{ \Carbon\Carbon::parse(
                        $booking->start_date
                    )->format('d/m/Y H:i') }}

                </strong>

            </div>

            <div class="booking-summary-row">

                <span>Pengembalian</span>

                <strong>

                    {{ \Carbon\Carbon::parse(
                        $booking->end_date
                    )->format('d/m/Y H:i') }}

                </strong>

            </div>

            <div class="booking-summary-row">

                <span>Durasi</span>

                <strong>
                    {{ $booking->duration }} hari
                </strong>

            </div>

            <hr>

            <div class="booking-summary-row">

                <strong>Total biaya</strong>

                <strong class="booking-total">

                    Rp{{ number_format(
                        $booking->total_price, 0, ',', '.'
                    ) }}

                </strong>

            </div>

        </div>

        <a href="{{ route('bookings.index') }}"
        class="btn btn-primary-custom w-100 mt-4">

            <i class="bi bi-receipt me-2"></i>

            Lihat Pesanan Saya

            <i class="bi bi-arrow-right ms-2"></i>

        </a>

        <a href="{{ route('home') }}"
            class="btn btn-outline-custom w-100 mt-2">

            <i class="bi bi-house-door"></i>

            Kembali ke Beranda

        </a>

        <a href="{{ route('cars.index') }}"
           class="btn btn-outline-custom w-100 mt-2">

            Lihat Mobil Lain

        </a>

    </div>

</div>

@endsection

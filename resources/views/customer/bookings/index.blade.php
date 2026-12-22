
@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')

<div class="booking-list-page">

    <!-- Judul halaman -->
    <div class="mb-4">

        <div class="section-label mb-2">
            Penyewaan kendaraan
        </div>

        <h1 class="booking-page-title">
            Pesanan Saya
        </h1>

        <p class="text-muted-custom">
            Pantau status dan riwayat penyewaan kendaraanmu.
        </p>

    </div>

    <!-- Ringkasan pesanan -->
    <div class="row g-3 mb-4">

        <div class="col-6">

            <div class="custom-card booking-stat-card">

                <div class="booking-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="text-muted-custom">
                    Total Pesanan
                </div>

                <h2 class="booking-stat-number">
                    {{ $totalBookings }}
                </h2>

            </div>

        </div>

        <div class="col-6">

            <div class="custom-card booking-stat-card">

                <div class="booking-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div class="text-muted-custom">
                    Disetujui
                </div>

                <h2 class="booking-stat-number">
                    {{ $approvedBookings }}
                </h2>

            </div>

        </div>

    </div>

    <!-- Daftar pesanan -->
    <div class="row g-3">

        @forelse($bookings as $booking)

            @php
                $statusMap = [
                    'pending' => ['Menunggu Persetujuan', 'pending'],
                    'approved' => ['Menunggu Pembayaran', 'approved'],
                    'rejected' => ['Ditolak', 'rejected'],
                    'waiting_payment' => ['Menunggu Verifikasi', 'pending'],
                    'paid' => ['Sudah Dibayar', 'approved'],
                    'ongoing' => ['Sedang Disewa', 'ongoing'],
                    'completed' => ['Selesai', 'approved'],
                    'cancelled' => ['Dibatalkan', 'cancelled'],
                ];

                $awaitingPayment = $booking->status === 'approved';

                $awaitingVerification =
                    $booking->status === 'waiting_payment';

                $status = $statusMap[$booking->status]
                    ?? ['Tidak diketahui', 'cancelled'];
            @endphp

            <div class="col-12 col-lg-6">

                <article class="custom-card booking-list-card">

                    <!-- Kode dan status -->
                    <div class="booking-list-header">

                        <div>
                            <small class="text-muted-custom">
                                Kode Pesanan
                            </small>

                            <div class="booking-list-code">
                                {{ $booking->booking_code }}
                            </div>
                        </div>

                        <span class="booking-status
                                     booking-status-{{ $status[1] }}">

                            {{ $status[0] }}

                        </span>

                    </div>

                    <hr>

                    <!-- Informasi kendaraan -->
                    <div class="booking-list-car">

                        <div class="booking-list-image">

                            @if(
                                $booking->car?->image &&
                                \Illuminate\Support\Facades\Storage::disk('public')
                                    ->exists($booking->car->image)
                            )

                                <img
                                    src="{{ asset('storage/' . $booking->car->image) }}"
                                    alt="{{ $booking->car->name }}">

                            @elseif(
                                $booking->car?->image &&
                                file_exists(public_path($booking->car->image))
                            )

                                <img
                                    src="{{ asset($booking->car->image) }}"
                                    alt="{{ $booking->car->name }}">

                            @else

                                <i class="bi bi-car-front-fill"></i>

                            @endif

                        </div>

                        <div>

                            <h3 class="booking-list-car-name">
                                {{ $booking->car?->name ?? 'Kendaraan' }}
                            </h3>

                            <div class="text-muted-custom">
                                {{ $booking->car?->category?->name ?? '-' }}
                            </div>

                            <div class="text-muted-custom mt-1">

                                <i class="bi bi-calendar3 me-1"></i>

                                {{ $booking->duration }} hari

                            </div>

                        </div>

                    </div>

                    <hr>

                    <!-- Jadwal penyewaan -->
                    <div class="row g-3">

                        <div class="col-6">

                            <small class="text-muted-custom">

                                <i class="bi bi-calendar-event me-1"></i>

                                Pengambilan

                            </small>

                            <div class="fw-semibold mt-1">

                                {{ $booking->start_date->format('d/m/Y') }}

                            </div>

                            <small class="text-muted-custom">

                                {{ $booking->start_date->format('H:i') }}

                            </small>

                        </div>

                        <div class="col-6">

                            <small class="text-muted-custom">

                                <i class="bi bi-calendar-check me-1"></i>

                                Pengembalian

                            </small>

                            <div class="fw-semibold mt-1">

                                {{ $booking->end_date->format('d/m/Y') }}

                            </div>

                            <small class="text-muted-custom">

                                {{ $booking->end_date->format('H:i') }}

                            </small>

                        </div>

                        <div class="col-12">

                            <small class="text-muted-custom">

                                <i class="bi bi-geo-alt me-1"></i>

                                Lokasi Pengambilan

                            </small>

                            <div class="fw-semibold mt-1">

                                {{ $booking->pickup_location }}

                            </div>

                        </div>

                    </div>

                    <!-- Informasi status -->
                    @if($booking->status === 'pending')

                        <div class="booking-notice notice-pending">

                            <i class="bi bi-clock-history me-1"></i>

                            Pesanan sedang menunggu persetujuan administrator.

                        </div>

                    @elseif($booking->status === 'approved')

                        <div class="booking-notice notice-approved">

                            <i class="bi bi-check-circle me-1"></i>

                            Pesanan telah disetujui administrator.

                            @if($booking->payment_deadline)

                                <div class="mt-2">

                                    Batas pembayaran:

                                    <strong>

                                        {{ $booking->payment_deadline->format('d/m/Y H:i') }}

                                    </strong>

                                </div>

                                @if($booking->payment_deadline->isPast())

                                    <div class="text-danger mt-1">

                                        Batas waktu pembayaran telah terlewati.

                                    </div>

                                @endif

                            @endif

                        </div>

                    @elseif($booking->status === 'waiting_payment')

                        <div class="booking-verification-notice mt-3">

                            <i class="bi bi-hourglass-split"></i>

                            <div>

                                <strong>
                                    Menunggu verifikasi pembayaran
                                </strong>

                                <p class="mb-0">
                                    Bukti pembayaran telah dikirim.
                                    Silakan menunggu konfirmasi dari administrator.
                                </p>

                            </div>

                        </div>
                    @elseif($booking->status === 'rejected')

                        <div class="booking-notice notice-rejected">

                            <i class="bi bi-x-circle me-1"></i>

                            Pesanan ditolak.

                            @if($booking->admin_notes)

                                <div class="mt-2">

                                    Alasan:
                                    {{ $booking->admin_notes }}

                                </div>

                            @endif

                        </div>

                    @endif

                    <hr>

                    <!-- Total biaya -->
                    <div class="d-flex justify-content-between
                                align-items-center gap-2">

                        <span class="text-muted-custom">
                            Total Biaya
                        </span>

                        <strong class="booking-list-price">

                            Rp{{ number_format(
                                $booking->total_price,
                                0,
                                ',',
                                '.'
                            ) }}

                        </strong>

                    </div>

                    @if($booking->latestPayment?->is_simulation)
                        <div class="mt-3">
                            <span class="badge text-bg-warning">Pembayaran Simulasi</span>
                        </div>
                    @endif

                    @if($booking->latestPayment?->status === 'rejected')
                        <div class="booking-rejected-notice">
                            <div class="fw-semibold mb-1">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                Bukti Pembayaran Ditolak
                            </div>
                            <div>{{ $booking->latestPayment->rejection_reason ?? 'Silakan hubungi administrator.' }}</div>
                            @if($booking->status === 'approved'
                                && $booking->payment_deadline?->isFuture()
                                && $booking->start_date->isFuture())
                                <div class="mt-2">Buka detail pesanan untuk mengunggah ulang bukti pembayaran.</div>
                            @endif
                        </div>
                    @endif

                    @if($booking->status === 'cancelled')

                        <div class="booking-cancellation-notice mt-3">

                            <div class="cancellation-icon">
                                <i class="bi bi-calendar-x"></i>
                            </div>

                            <div class="cancellation-content">

                                <h5>Pesanan Dibatalkan</h5>

                                <p class="mb-0">

                                    {{ $booking->cancellation_reason
                                        ?? 'Pesanan ini sudah tidak aktif.' }}

                                </p>

                            </div>

                        </div>

                    @endif

                    @include('customer.bookings.return-info')

                    <!-- Tombol detail pesanan -->
                    <a href="{{ route('bookings.show', $booking) }}"
                    class="btn btn-outline-custom w-100 mt-3">

                        Lihat Detail Pesanan

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>
                    </article>
            </div>

        @empty

            <div class="col-12">

                <div class="custom-card booking-empty-state">

                    <i class="bi bi-receipt"></i>

                    <h4 class="mt-3">
                        Belum Ada Pesanan
                    </h4>

                    <p class="text-muted-custom">

                        Kamu belum memiliki pesanan kendaraan.
                        Yuk, mulai perjalanan pertamamu!

                    </p>

                    <a href="{{ route('cars.index') }}"
                       class="btn btn-primary-custom">

                        Cari Mobil

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        @endforelse

    </div>

    <!-- Pagination -->
    <div class="mt-4">

        {{ $bookings->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection


@extends('layouts.customer')

@section('title', 'Detail Pesanan')

@section('content')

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

    $status = $statusMap[$booking->status]
        ?? ['Tidak diketahui', 'cancelled'];
        $awaitingPayment = $booking->status === 'approved';

        $awaitingVerification =
            $booking->status === 'waiting_payment';

        $isPaid = in_array($booking->status, [
            'paid',
            'ongoing',
            'completed'
        ], true);

        $paymentExpired = $awaitingPayment
            && $booking->payment_deadline
            && $booking->payment_deadline->lte(now());

        $canPay = $awaitingPayment
            && $booking->payment_deadline
            && !$paymentExpired
            && $booking->start_date->isFuture();

        $isCancelled = $booking->status === 'cancelled';

        $isRejected = $booking->status === 'rejected';

@endphp

<div class="booking-detail-page">

    <div class="mb-4">

        <div class="section-label mb-2">
            Informasi Penyewaan
        </div>

        <h1 class="booking-page-title">
            Detail Pesanan
        </h1>

        <p class="text-muted-custom">
            Lihat informasi penyewaan kendaraanmu.
        </p>

    </div>

    @include('customer.partials.payment-alerts')

    @if($booking->status === 'cancelled')

        <div class="booking-cancellation-notice">

            <div class="cancellation-icon">
                <i class="bi bi-calendar-x"></i>
            </div>

            <div class="cancellation-content">

                <h5>Pesanan Dibatalkan</h5>

                <p class="mb-2">
                    {{ $booking->cancellation_reason
                        ?? 'Pesanan ini telah dibatalkan.' }}
                </p>

                @if($booking->cancelled_at)

                    <small>
                        Waktu pembatalan:
                        {{ $booking->cancelled_at->format('d/m/Y H:i') }}
                    </small>

                @endif

                <div class="mt-3">

                    <a href="{{ route('cars.index') }}"
                    class="btn btn-sm btn-outline-custom">

                        <i class="bi bi-car-front me-1"></i>

                        Cari Mobil Kembali

                    </a>

                </div>

            </div>

        </div>

    @endif
    
    @if($booking->latestPayment?->is_simulation)

        <div class="alert alert-warning">

            <i class="bi bi-info-circle me-2"></i>

            Pembayaran ini merupakan simulasi
            untuk pengujian sistem.

        </div>

    @endif

    @if($booking->latestPayment?->status === 'rejected')
        <div class="booking-rejected-notice">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-circle me-1"></i>
                Bukti Pembayaran Ditolak
            </div>
            <div>
                Alasan: {{ $booking->latestPayment->rejection_reason ?? 'Silakan hubungi administrator.' }}
            </div>
            @if($canPay)
                <div class="mt-2">Silakan unggah ulang bukti pembayaran sebelum batas waktu berakhir.</div>
            @else
                <div class="mt-2">Pengiriman ulang tidak tersedia. Silakan hubungi administrator.</div>
            @endif
        </div>
    @endif

    @if($booking->status === 'paid')
        <div class="alert alert-info">
            <strong><i class="bi bi-key me-2"></i>Menunggu Pengambilan Kendaraan</strong>
            <p class="mb-0 mt-2">Jadwal pengambilan: {{ $booking->start_date->format('d/m/Y H:i') }}.
                Lokasi: {{ $booking->pickup_location }}.
                @if($booking->end_date->lte(now()))
                    Jadwal sewa sudah berakhir; hubungi administrator.
                @endif
            </p>
        </div>
    @elseif($booking->picked_up_at)
        <div class="alert alert-success">
            <strong><i class="bi bi-check-circle me-2"></i>Kendaraan Telah Diserahterimakan</strong>
            <p class="mb-1 mt-2">Waktu pengambilan: {{ $booking->picked_up_at->format('d/m/Y H:i') }}</p>
            <p class="mb-1">Jadwal pengembalian: {{ $booking->end_date->format('d/m/Y H:i') }}</p>
            @if($booking->handover_notes)
                <div class="text-break">Catatan: {{ $booking->handover_notes }}</div>
            @endif
        </div>
    @endif

    @include('customer.bookings.return-info')

    <div class="row g-4">

        <div class="col-lg-8">

            <section class="custom-card booking-detail-card mb-3">

                <div class="booking-list-header">

                    <div>

                        <small class="text-muted-custom">
                            Kode Pemesanan
                        </small>

                        <div class="fw-bold mt-1">

                            {{ $booking->booking_code }}

                        </div>

                    </div>

                    <span class="booking-status
                                 booking-status-{{ $status[1] }}">

                        {{ $status[0] }}

                    </span>

                </div>

                <hr>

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

                        <h2 class="booking-list-car-name">

                            {{ $booking->car?->name ?? 'Kendaraan' }}

                        </h2>

                        <div class="text-muted-custom mb-2">

                            {{ $booking->car?->category?->name ?? '-' }}

                        </div>

                        <div class="d-flex flex-wrap gap-3">

                            <span class="text-muted-custom">

                                <i class="bi bi-people me-1"></i>

                                {{ $booking->car?->seats ?? '-' }} Kursi

                            </span>

                            <span class="text-muted-custom">

                                <i class="bi bi-gear me-1"></i>

                                @if($booking->car)

                                    {{ $booking->car->transmission === 'automatic'
                                        ? 'Otomatis'
                                        : 'Manual' }}

                                @else

                                    -

                                @endif

                            </span>

                        </div>

                    </div>

                </div>

            </section>

            <section class="custom-card booking-detail-card mb-3">

                <h2 class="section-title mb-3">

                    <i class="bi bi-calendar3 me-2"></i>

                    Jadwal Penyewaan

                </h2>

                <div class="row g-3">

                    <div class="col-sm-6">

                        <div class="booking-schedule-box border rounded-3 p-3">

                            <small class="text-muted-custom">
                                Tanggal Pengambilan
                            </small>

                            <div class="fw-bold mt-2">

                                {{ $booking->start_date->format('d/m/Y') }}

                            </div>

                            <div class="text-muted-custom">

                                <i class="bi bi-clock me-1"></i>

                                {{ $booking->start_date->format('H:i') }}

                            </div>

                        </div>

                    </div>

                    <div class="col-sm-6">

                        <div class="booking-schedule-box border rounded-3 p-3">

                            <small class="text-muted-custom">
                                Tanggal Pengembalian
                            </small>

                            <div class="fw-bold mt-2">

                                {{ $booking->end_date->format('d/m/Y') }}

                            </div>

                            <div class="text-muted-custom">

                                <i class="bi bi-clock me-1"></i>

                                {{ $booking->end_date->format('H:i') }}

                            </div>

                        </div>

                    </div>

                </div>

                <hr>

                <div class="mb-3">

                    <small class="text-muted-custom">

                        <i class="bi bi-geo-alt me-1"></i>

                        Lokasi Pengambilan

                    </small>

                    <div class="fw-semibold mt-1">

                        {{ $booking->pickup_location }}

                    </div>

                </div>

                <div>

                    <small class="text-muted-custom">

                        <i class="bi bi-calendar-check me-1"></i>

                        Durasi Penyewaan

                    </small>

                    <div class="fw-semibold mt-1">

                        {{ $booking->duration }} hari

                    </div>

                </div>

            </section>


            <!-- Timeline Status Pemesanan -->
            <section class="custom-card booking-detail-card">

                <h2 class="section-title mb-4">

                    <i class="bi bi-clock-history me-2"></i>

                    Status Pemesanan

                </h2>

                <div class="booking-timeline">

                    <!-- 1. Pesanan dibuat -->
                    <div class="booking-timeline-item">

                        <div class="booking-timeline-icon timeline-success">

                            <i class="bi bi-check-lg"></i>

                        </div>

                        <div class="booking-timeline-content">

                            <h3>Pesanan Dibuat</h3>

                            <p>
                                {{ $booking->created_at->format('d/m/Y H:i') }}
                            </p>

                        </div>

                    </div>

                    <!-- 2. Persetujuan administrator -->

                    @if($isRejected)

                        <div class="booking-timeline-item">

                            <div class="booking-timeline-icon timeline-rejected">

                                <i class="bi bi-x-lg"></i>

                            </div>

                            <div class="booking-timeline-content">

                                <h3 class="text-danger">
                                    Pesanan Ditolak
                                </h3>

                                <p>

                                    {{ $booking->admin_notes
                                        ?? 'Pesanan ditolak administrator.' }}

                                </p>

                            </div>

                        </div>

                    @elseif($booking->approved_at)

                        <div class="booking-timeline-item">

                            <div class="booking-timeline-icon timeline-success">

                                <i class="bi bi-check-lg"></i>

                            </div>

                            <div class="booking-timeline-content">

                                <h3>Pesanan Disetujui</h3>

                                <p>

                                    {{ $booking->approved_at->format('d/m/Y H:i') }}

                                </p>

                            </div>

                        </div>

                    @elseif(!$isCancelled)

                        <div class="booking-timeline-item">

                            <div class="booking-timeline-icon timeline-pending">

                                <i class="bi bi-clock"></i>

                            </div>

                            <div class="booking-timeline-content">

                                <h3>Menunggu Persetujuan</h3>

                                <p>
                                    Pesanan sedang diperiksa administrator.
                                </p>

                            </div>

                        </div>

                    @endif

                    <!-- Status pembatalan -->

                    @if($isCancelled)

                        <div class="booking-timeline-item">

                            <div class="booking-timeline-icon timeline-rejected">

                                <i class="bi bi-x-lg"></i>

                            </div>

                            <div class="booking-timeline-content">

                                <h3>Pesanan Dibatalkan</h3>

                                <p>
                                    Penyewaan kendaraan telah dibatalkan.
                                </p>

                            </div>

                        </div>

                    @endif

                    @if(!$isRejected && !$isCancelled)

                        <!-- 3. Pembayaran -->
                        <div class="booking-timeline-item">

                            @if($isPaid)

                                <div class="booking-timeline-icon timeline-success">

                                    <i class="bi bi-check-lg"></i>

                                </div>

                                <div class="booking-timeline-content">

                                    <h3>Pembayaran Terverifikasi</h3>

                                    <p>
                                        Pembayaran telah diselesaikan.
                                    </p>

                                </div>

                            @elseif($awaitingVerification)

                                <div class="booking-timeline-icon timeline-pending">

                                    <i class="bi bi-hourglass-split"></i>

                                </div>

                                <div class="booking-timeline-content">

                                    <h3>Menunggu Verifikasi Pembayaran</h3>

                                    <p>
                                        Bukti pembayaran telah dikirim dan
                                        sedang diperiksa oleh administrator.
                                    </p>

                                </div>

                            @elseif($paymentExpired)

                                <div class="booking-timeline-icon timeline-rejected">

                                    <i class="bi bi-clock"></i>

                                </div>

                                <div class="booking-timeline-content">

                                    <h3 class="text-danger">
                                        Batas Pembayaran Terlewati
                                    </h3>

                                    <p>
                                        Waktu pembayaran telah berakhir.
                                    </p>

                                </div>

                            @elseif($canPay)

                                <div class="booking-timeline-icon timeline-pending">

                                    <i class="bi bi-wallet2"></i>

                                </div>

                                <div class="booking-timeline-content">

                                    <h3>Menunggu Pembayaran</h3>

                                    <p>
                                        Silakan melakukan pembayaran.
                                    </p>

                                </div>

                            @else

                                <div class="booking-timeline-icon timeline-inactive">

                                    <i class="bi bi-wallet2"></i>

                                </div>

                                <div class="booking-timeline-content timeline-muted">

                                    <h3>Pembayaran</h3>

                                    <p>
                                        {{ $awaitingPayment
                                            ? 'Pembayaran tidak tersedia saat ini.'
                                            : 'Menunggu persetujuan pesanan.' }}
                                    </p>

                                </div>

                            @endif

                        </div>

                        <!-- 4. Pengambilan kendaraan -->

                        <div class="booking-timeline-item">

                            <div class="booking-timeline-icon
                                {{ in_array(
                                    $booking->status,
                                    ['ongoing', 'completed'],
                                    true
                                ) ? 'timeline-success' : 'timeline-inactive' }}">

                                <i class="bi bi-car-front"></i>

                            </div>

                            <div class="booking-timeline-content">

                                <h3>Pengambilan Kendaraan</h3>

                                <p>

                                    @if(in_array(
                                        $booking->status,
                                        ['ongoing', 'completed'],
                                        true
                                    ))

                                        Kendaraan telah diambil pelanggan.

                                    @else

                                        Menunggu pengambilan kendaraan.

                                    @endif

                                </p>

                            </div>

                        </div>

                        <!-- 5. Penyewaan selesai -->

                        <div class="booking-timeline-item">

                            <div class="booking-timeline-icon
                                {{ $booking->status === 'completed'
                                    ? 'timeline-success'
                                    : 'timeline-inactive' }}">

                                <i class="bi bi-flag"></i>

                            </div>

                            <div class="booking-timeline-content">

                                <h3>Penyewaan Selesai</h3>

                                <p>

                                    {{ $booking->status === 'completed'
                                        ? 'Penyewaan kendaraan telah selesai.'
                                        : 'Penyewaan belum selesai.' }}

                                </p>

                            </div>

                        </div>

                    @endif

                </div>

            </section>

        </div>

        <div class="col-lg-4">

            <section class="custom-card booking-detail-card">

                <h2 class="section-title mb-4">

                    <i class="bi bi-receipt me-2"></i>

                    Rincian Biaya

                </h2>

                <div class="booking-summary-row">

                    <span class="text-muted-custom">
                        Harga per hari
                    </span>

                    <strong>

                        Rp{{ number_format(
                            $booking->price_per_day,
                            0,
                            ',',
                            '.'
                        ) }}

                    </strong>

                </div>

                <div class="booking-summary-row mt-3">

                    <span class="text-muted-custom">
                        Durasi
                    </span>

                    <strong>

                        {{ $booking->duration }} hari

                    </strong>

                </div>

                <hr>

                <div class="booking-summary-row">

                    <strong>
                        Total Biaya
                    </strong>

                    <strong class="booking-list-price">

                        Rp{{ number_format(
                            $booking->total_price,
                            0,
                            ',',
                            '.'
                        ) }}

                    </strong>

                </div>
                
                <!-- Informasi pembayaran -->

                @if($canPay)

                    <div class="payment-notice payment-notice-warning">

                        <div class="payment-notice-icon">

                            <i class="bi bi-clock-history"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Batas Waktu Pembayaran</h4>

                            <strong class="payment-deadline">

                                {{ $booking->payment_deadline->format('d/m/Y H:i') }}

                            </strong>

                            <p>
                                Lakukan pembayaran sebelum batas waktu berakhir.
                            </p>

                        </div>

                    </div>

                    <!-- Tombol pembayaran aktif -->
                    <a href="{{ route('bookings.payment', $booking) }}"
                    class="btn btn-primary-custom w-100 mt-3">

                        <i class="bi bi-wallet2 me-2"></i>

                        {{ $booking->latestPayment?->status === 'rejected'
                            ? 'Upload Ulang Bukti Pembayaran'
                            : 'Lanjutkan Pembayaran' }}

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                @elseif($awaitingVerification)

                    <div class="payment-notice payment-notice-warning">

                        <div class="payment-notice-icon">

                            <i class="bi bi-hourglass-split"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Menunggu Verifikasi</h4>

                            <p>
                                Bukti pembayaran sudah diterima.
                                Silakan menunggu verifikasi
                                dari administrator.
                            </p>

                        </div>

                    </div>

                @elseif($booking->status === 'pending')

                    <div class="payment-notice payment-notice-warning">

                        <div class="payment-notice-icon">

                            <i class="bi bi-hourglass-split"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Menunggu Persetujuan</h4>

                            <p>
                                Pembayaran tersedia setelah pesanan
                                disetujui administrator.
                            </p>

                        </div>

                    </div>

                @elseif($isRejected)

                    <div class="payment-notice payment-notice-danger">

                        <div class="payment-notice-icon">

                            <i class="bi bi-x-circle"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Pesanan Ditolak</h4>

                            <p>
                                Kamu tidak perlu melakukan pembayaran.
                            </p>

                        </div>

                    </div>

                @elseif($isCancelled)

                    <div class="payment-notice payment-notice-danger">

                        <div class="payment-notice-icon">

                            <i class="bi bi-x-circle"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Pesanan Dibatalkan</h4>

                            <p>
                                Pembayaran tidak tersedia.
                            </p>

                        </div>

                    </div>

                @elseif($isPaid)

                    <div class="payment-notice payment-notice-success">

                        <div class="payment-notice-icon">

                            <i class="bi bi-check-circle"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Pembayaran Berhasil</h4>

                            <p>
                                Pembayaran telah terverifikasi.
                            </p>

                        </div>

                    </div>

                @elseif($paymentExpired)

                    <div class="payment-notice payment-notice-danger">

                        <div class="payment-notice-icon">

                            <i class="bi bi-clock-history"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Batas Pembayaran Terlewati</h4>

                            <strong class="payment-deadline">

                                {{ $booking->payment_deadline->format('d/m/Y H:i') }}

                            </strong>

                            <p>
                                Hubungi administrator untuk informasi
                                lebih lanjut.
                            </p>

                        </div>

                    </div>

                @else

                    <div class="payment-notice payment-notice-warning">

                        <div class="payment-notice-icon">

                            <i class="bi bi-info-circle"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Pembayaran Belum Tersedia</h4>

                            <p>
                                Hubungi administrator untuk memeriksa
                                status pesanan.
                            </p>

                        </div>

                    </div>

                @endif
                <a href="{{ route('bookings.index') }}"
                class="btn btn-outline-custom w-100 mt-4">

                    <i class="bi bi-arrow-left me-2"></i>

                    Kembali ke Pesanan

                </a>
            </section>

        </div>

    </div>

</div>

@endsection


@extends('layouts.customer')

@section('title', 'Pembayaran Pesanan')

@section('content')

@php

    $bankEnabled = config('payment.bank.enabled') === true;

    $bankName = trim((string) config('payment.bank.name'));

    $bankAccountNumber = trim((string) config(
        'payment.bank.account_number'
    ));

    $bankAccountHolder = trim((string) config(
        'payment.bank.account_holder'
    ));

    $bankReady = $bankEnabled
        && $bankName !== ''
        && $bankAccountNumber !== ''
        && $bankAccountHolder !== '';

    $testUploadsEnabled = app()->environment('local')
        && config('payment.test_uploads') === true
        && config('payment.bank.enabled') === false;
@endphp

<div class="booking-detail-page payment-page">

    <!-- Tombol kembali -->
    <a href="{{ route('bookings.show', $booking) }}"
       class="btn btn-outline-custom mb-4">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali ke Detail Pesanan

    </a>

    <!-- Judul halaman -->
    <div class="mb-4">

        <div class="section-label mb-2">
            Pembayaran Penyewaan
        </div>

        <h1 class="booking-page-title">
            Pembayaran Pesanan
        </h1>

        <p class="text-muted-custom">
            Selesaikan pembayaran untuk melanjutkan
            penyewaan kendaraanmu.
        </p>

    </div>

    @include('customer.partials.payment-alerts')
    <!-- Batas waktu pembayaran -->
    <div class="payment-notice payment-notice-warning mb-4">

        <div class="payment-notice-icon">

            <i class="bi bi-clock-history"></i>

        </div>

        <div class="payment-notice-content">

            <h4>
                Batas Waktu Pembayaran
            </h4>

            <strong class="payment-deadline">

                {{ $booking->payment_deadline->format('d/m/Y H:i') }}

            </strong>

            <p>
                Pembayaran harus diselesaikan sebelum
                batas waktu berakhir.
            </p>

        </div>

    </div>

    <div class="row g-4">

        <!-- KOLOM KIRI -->
        <div class="col-lg-7">

            <!-- Ringkasan pesanan -->
            <section class="custom-card booking-detail-card
                            payment-order-card mb-3">

                <h2 class="section-title mb-4">

                    <i class="bi bi-receipt me-2"></i>

                    Ringkasan Pesanan

                </h2>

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
                                 booking-status-pending">

                        Menunggu Pembayaran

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

                <hr>

                <!-- Jadwal penyewaan -->
                <div class="row g-3">

                    <div class="col-sm-6">

                        <div class="booking-schedule-box">

                            <small class="text-muted-custom">
                                Pengambilan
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

                        <div class="booking-schedule-box">

                            <small class="text-muted-custom">
                                Pengembalian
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

                <!-- Harga per hari -->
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

                <!-- Durasi -->
                <div class="booking-summary-row mt-3">

                    <span class="text-muted-custom">
                        Durasi penyewaan
                    </span>

                    <strong>

                        {{ $booking->duration }} hari

                    </strong>

                </div>

                <hr>

                <!-- Total pembayaran -->
                <div class="payment-amount-box p-3 rounded-3"
                     style="background: var(--background);">

                    <small class="text-muted-custom">
                        Total Pembayaran
                    </small>

                    <h2 class="booking-list-price mt-2 mb-0">

                        Rp{{ number_format(
                            $booking->total_price,
                            0,
                            ',',
                            '.'
                        ) }}

                    </h2>

                </div>

            </section>

            <!-- Petunjuk pembayaran -->
            <section class="custom-card booking-detail-card
                            payment-guide-card">

                <h2 class="section-title mb-4">

                    <i class="bi bi-info-circle me-2"></i>

                    Cara Pembayaran

                </h2>

                @if(!$bankReady)

                    <div class="alert alert-warning">

                        Panduan ini merupakan contoh alur pembayaran.
                        Jangan melakukan transfer sungguhan.

                    </div>

                @endif

                <ol class="payment-instruction-list ps-3 mb-0">

                    <li class="mb-3">

                        Buka aplikasi mobile banking,
                        internet banking, atau ATM.

                    </li>

                    <li class="mb-3">

                        Pilih menu transfer bank.

                    </li>

                    <li class="mb-3">

                        Masukkan nomor rekening tujuan
                        resmi yang ditampilkan.

                    </li>

                    <li class="mb-3">

                        Masukkan nominal transfer
                        sesuai total pembayaran.

                    </li>

                    <li class="mb-3">

                        Periksa kembali nama pemilik rekening
                        dan nominal sebelum melakukan transfer.

                    </li>

                    <li class="mb-3">

                        Simpan bukti transfer pembayaran.

                    </li>

                    <li>

                        Upload bukti pembayaran untuk
                        diverifikasi administrator.

                    </li>

                </ol>

            </section>

        </div>

        <!-- KOLOM KANAN -->
        <div class="col-lg-5">

            <!-- Informasi rekening -->
            <section class="custom-card booking-detail-card
                            payment-bank-card mb-3">

                <h2 class="section-title mb-4">

                    <i class="bi bi-bank me-2"></i>

                    Transfer Bank

                </h2>

                <!-- Nama bank -->
                <div class="mb-3">

                    <small class="text-muted-custom">
                        Nama Bank
                    </small>

                    <div class="fw-bold mt-1">

                        {{ $bankReady
                            ? $bankName
                            : 'Belum dikonfigurasi' }}

                    </div>

                </div>

                <!-- Nomor rekening -->
                <div class="mb-3">

                    <small class="text-muted-custom">
                        Nomor Rekening
                    </small>

                    <div class="payment-account-number
                                border rounded-3 p-3 mt-2">

                        <strong class="fs-5">

                            {{ $bankReady
                                ? $bankAccountNumber
                                : '•••• •••• ••••' }}

                        </strong>

                    </div>

                </div>

                <!-- Pemilik rekening -->
                <div class="mb-3">

                    <small class="text-muted-custom">
                        Atas Nama
                    </small>

                    <div class="fw-bold mt-1">

                        {{ $bankReady
                            ? $bankAccountHolder
                            : 'Belum dikonfigurasi' }}

                    </div>

                </div>

                @if(!$bankReady)

                    <div class="payment-notice
                                payment-notice-warning">

                        <div class="payment-notice-icon">

                            <i class="bi bi-exclamation-circle"></i>

                        </div>

                        <div class="payment-notice-content">

                            <h4>Mode Pengembangan</h4>

                            <p>

                                Transfer bank belum diaktifkan.
                                Jangan melakukan pembayaran sungguhan.

                            </p>

                        </div>

                    </div>

                @endif

            </section>

            <!-- Bukti pembayaran -->
            <section class="custom-card booking-detail-card
                            payment-upload-card">

                <h2 class="section-title mb-3">

                    <i class="bi bi-cloud-upload me-2"></i>

                    Bukti Pembayaran

                </h2>

                <p class="text-muted-custom">

                    Upload foto atau screenshot bukti transfer
                    agar administrator dapat memverifikasi
                    pembayaranmu.

                </p>

                <!-- Form upload pembayaran -->
                <form action="{{ route('bookings.payment.store', $booking) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="paymentForm"
                    data-upload-enabled="{{ $testUploadsEnabled ? 'true' : 'false' }}">

                    @csrf

                    <!-- Area pemilihan file -->
                    <div class="payment-upload-placeholder
                                border rounded-3 text-center p-4">

                        <i class="bi bi-cloud-arrow-up fs-1"></i>

                        <div class="fw-semibold mt-2">

                            Pilih Bukti Pembayaran

                        </div>

                        <small class="text-muted-custom">

                            Format JPG, JPEG, PNG, atau WEBP.

                        </small>

                        <small class="text-muted-custom">

                            Maksimal ukuran file 2 MB.

                        </small>

                        <div class="mt-3">

                            <label for="payment_proof"
                                class="visually-hidden">

                                Pilih file bukti pembayaran

                            </label>

                            <input type="file"
                                name="payment_proof"
                                id="payment_proof"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                                aria-describedby="paymentProofHelp"
                                required>

                        </div>

                    </div>

                    <!-- Preview bukti pembayaran -->
                    <div id="paymentPreview"
                        class="payment-preview border
                                rounded-3 p-3 mt-3"
                        hidden>

                        <h6 class="fw-bold mb-3">

                            <i class="bi bi-image me-2"></i>

                            Preview Bukti Pembayaran

                        </h6>

                        <!-- Gambar preview -->
                        <div class="payment-preview-image
                                    text-center rounded-3 p-2">

                            <img id="paymentPreviewImage"
                                alt="Preview bukti pembayaran"
                                class="img-fluid rounded-3"
                                style="max-height: 300px;
                                        object-fit: contain;">

                        </div>

                        <!-- Informasi file -->
                        <div class="d-flex align-items-center
                                    gap-2 mt-3">

                            <i class="bi bi-file-earmark-image fs-4"></i>

                            <div class="flex-grow-1 overflow-hidden">

                                <div id="paymentFileName"
                                    class="fw-semibold text-break">
                                </div>

                                <small id="paymentFileSize"
                                    class="text-muted-custom">
                                </small>

                            </div>

                        </div>

                        <!-- Tombol aksi gambar -->
                        <div class="payment-preview-actions
                                    d-flex flex-wrap gap-2 mt-3">

                            <button type="button"
                                    id="changePaymentProof"
                                    class="btn btn-outline-custom flex-fill">

                                <i class="bi bi-arrow-repeat me-1"></i>

                                Ganti Gambar

                            </button>

                            <button type="button"
                                    id="removePaymentProof"
                                    class="btn btn-outline-danger flex-fill">

                                <i class="bi bi-trash me-1"></i>

                                Hapus

                            </button>

                        </div>

                    </div>

                    <!-- Pesan kesalahan JavaScript -->
                    <div id="paymentPreviewError"
                        class="alert alert-danger mt-3"
                        role="alert"
                        hidden>
                    </div>

                    <!-- Informasi pengembangan -->
                    <small id="paymentProofHelp"
                        class="d-block text-muted-custom mt-3">

                        @if($testUploadsEnabled)

                            Mode pengujian lokal aktif.
                            Gunakan gambar contoh, bukan bukti
                            transaksi bank sungguhan.

                        @else

                            Pengiriman bukti pembayaran belum
                            diaktifkan. Kamu masih dapat menguji
                            pemilihan dan preview gambar.

                        @endif

                    </small>

                    <!-- Tombol pengiriman -->
                    <button type="submit"
                            id="submitPaymentButton"
                            class="btn btn-primary-custom w-100 mt-3"
                            disabled>

                        <i class="bi bi-send me-2"></i>

                        Kirim Bukti Pembayaran

                    </button>

                </form>

            </section>

        </div>

    </div>

</div>

@endsection
@push('scripts')

    <script src="{{ asset('assets/js/payment.js') }}"></script>

@endpush
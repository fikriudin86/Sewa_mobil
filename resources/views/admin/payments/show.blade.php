@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')

    @php
        $booking = $payment->booking;

        $statusMap = [
            'pending' => [
                'Menunggu Verifikasi',
                'warning'
            ],
            'verified' => [
                'Terverifikasi',
                'success'
            ],
            'rejected' => [
                'Ditolak',
                'danger'
            ],
        ];

        $status = $statusMap[$payment->status]
            ?? ['Tidak Diketahui', 'secondary'];

        $isSimulation = $payment->is_simulation;

        $canReview = $payment->status === 'pending'
            && $booking->status === 'waiting_payment'
            && $isSimulation
            && app()->environment('local')
            && config('payment.bank.enabled') === false;
    @endphp

<div class="payment-admin-page payment-admin-detail">
    <!-- Tombol kembali -->
    <a href="{{ route('admin.payments.index') }}"
       class="btn btn-outline-secondary mb-4">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali ke Pembayaran

    </a>

    <!-- Judul halaman -->
    <div class="mb-4">

        <div class="section-label">
            Informasi Transaksi
        </div>

        <h1 class="page-title">
            Detail Pembayaran
        </h1>

        <p class="text-muted-custom">
            Lihat informasi pembayaran dan bukti transfer pelanggan.
        </p>

    </div>

    <!-- Pesan pemberitahuan -->
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <div class="row g-4">

        <!-- Kolom kiri -->
        <div class="col-lg-7">

            <!-- Informasi pembayaran -->
            <section class="admin-panel mb-4">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2 mb-4">

                    <h2 class="panel-title mb-0">

                        <i class="bi bi-wallet2 me-2"></i>

                        Informasi Pembayaran

                    </h2>

                    <span class="badge text-bg-{{ $status[1] }}">

                        {{ $status[0] }}

                    </span>

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            ID Pembayaran
                        </small>

                        <div class="fw-semibold mt-1">

                            #PAY-{{ $payment->id }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Kode Pemesanan
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->booking_code }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Metode Pembayaran
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $payment->payment_method === 'bank_transfer'
                                ? 'Transfer Bank'
                                : $payment->payment_method }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Tanggal Upload
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $payment->created_at->format('d/m/Y H:i') }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Tanggal Verifikasi
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $payment->verified_at?->format('d/m/Y H:i')
                                ?? 'Belum diverifikasi' }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Batas Pembayaran
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->payment_deadline?->format('d/m/Y H:i')
                                ?? '-' }}

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                <div class="text-muted-custom mb-2">
                    Nominal Pembayaran
                </div>

                <h2 class="payment-amount fw-bold mb-0">

                    Rp{{ number_format(
                        $payment->amount,
                        0,
                        ',',
                        '.'
                    ) }}

                </h2>

                @if($isSimulation)

                    <div class="alert alert-warning mt-3 mb-0">

                        <i class="bi bi-info-circle me-2"></i>

                        Pembayaran ini merupakan simulasi
                        untuk pengujian sistem.

                    </div>

                @endif

                @if($canReview)

                    <hr>

                    <div class="payment-review-actions">

                        <h5 class="mb-2">
                            Tindakan Administrator
                        </h5>

                        <p class="text-muted small mb-3">
                            Periksa bukti pembayaran sebelum
                            menentukan hasil verifikasi.
                        </p>

                        @if(!$hasProof)

                            <div class="alert alert-warning small">
                                Bukti pembayaran tidak tersedia.
                            </div>

                        @endif

                        <button type="button"
                                class="btn btn-payment-verify w-100 mb-2"
                                data-bs-toggle="modal"
                                data-bs-target="#verifyPaymentModal"
                                @disabled(!$hasProof)>

                            <i class="bi bi-check-circle me-2"></i>
                            Verifikasi Pembayaran

                        </button>

                        <button type="button"
                                class="btn btn-payment-reject w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#rejectPaymentModal">

                            <i class="bi bi-x-circle me-2"></i>
                            Tolak Pembayaran

                        </button>

                    </div>

                @endif

            </section>

            <!-- Informasi pelanggan -->
            <section class="admin-panel mb-4">

                <h2 class="panel-title mb-4">

                    <i class="bi bi-person-circle me-2"></i>

                    Informasi Pelanggan

                </h2>

                <div class="row g-3">

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Nama Pelanggan
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->user->name }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Nomor Telepon
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->user->phone ?? '-' }}

                        </div>

                    </div>

                    <div class="col-12">

                        <small class="text-muted-custom">
                            Email
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->user->email }}

                        </div>

                    </div>

                </div>

            </section>

            <!-- Informasi penyewaan -->
            <section class="admin-panel mb-4">

                <h2 class="panel-title mb-4">

                    <i class="bi bi-car-front me-2"></i>

                    Informasi Penyewaan

                </h2>

                <div class="row g-3">

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Kendaraan
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->car->name }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Nomor Polisi
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->car->plate_number }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Tanggal Pengambilan
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->start_date->format('d/m/Y H:i') }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Tanggal Pengembalian
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->end_date->format('d/m/Y H:i') }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Durasi
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->duration }} hari

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted-custom">
                            Harga per Hari
                        </small>

                        <div class="fw-semibold mt-1">

                            Rp{{ number_format(
                                $booking->price_per_day,
                                0,
                                ',',
                                '.'
                            ) }}

                        </div>

                    </div>

                    <div class="col-12">

                        <small class="text-muted-custom">
                            Lokasi Pengambilan
                        </small>

                        <div class="fw-semibold mt-1">

                            {{ $booking->pickup_location }}

                        </div>

                    </div>

                </div>

                <hr>

                <a href="{{ route(
                    'admin.bookings.show',
                    $booking
                ) }}"
                   class="btn btn-outline-secondary w-100">

                    <i class="bi bi-clipboard-check me-2"></i>

                    Lihat Detail Pesanan

                </a>

            </section>

        </div>

        <!-- Kolom kanan -->
        <div class="col-lg-5">

            <!-- Preview bukti pembayaran -->
            <section class="admin-panel mb-4">

                <h2 class="panel-title mb-3">

                    <i class="bi bi-image me-2"></i>

                    Bukti Pembayaran

                </h2>

                @if($hasProof)

                    <div class="payment-proof-frame">

                        <img src="{{ route('admin.payments.proof', $payment) }}"
                            alt="Bukti pembayaran"
                            class="payment-proof-image">

                    </div>

                    <a href="{{ route(
                        'admin.payments.proof',
                        $payment
                    ) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn payment-detail-button w-100 mt-3">

                        <i class="bi bi-zoom-in me-2"></i>

                        Lihat Ukuran Penuh

                    </a>

                    <small class="d-block text-muted-custom mt-3">

                        <i class="bi bi-shield-check me-1"></i>

                        File tersimpan pada storage privat.

                    </small>

                @else

                    <div class="text-center border rounded-3 py-5">

                        <i class="bi bi-image fs-1 text-muted"></i>

                        <h6 class="mt-3">

                            Bukti pembayaran tidak tersedia

                        </h6>

                        <p class="text-muted-custom mb-0">

                            File belum tersedia atau tidak ditemukan.

                        </p>

                    </div>

                @endif

            </section>

            <!-- Status verifikasi -->
            <section class="admin-panel mb-4">

                <h2 class="panel-title mb-3">

                    <i class="bi bi-shield-check me-2"></i>

                    Status Verifikasi

                </h2>

                @if($payment->status === 'pending')

                    <div class="alert alert-warning mb-0">

                        <strong>Menunggu Verifikasi</strong>

                        <p class="mb-0 mt-2">

                            Bukti pembayaran sedang menunggu
                            pemeriksaan administrator.

                        </p>

                    </div>

                @elseif($payment->status === 'verified')

                    <div class="alert alert-success mb-0">

                        <strong>Pembayaran Terverifikasi</strong>

                        <p class="mb-0 mt-2">

                            Pembayaran telah disetujui administrator.

                        </p>

                    </div>

                @elseif($payment->status === 'rejected')

                    <div class="alert alert-danger mb-0">

                        <strong>Pembayaran Ditolak</strong>

                        <p class="mb-0 mt-2">

                            Bukti pembayaran tidak disetujui.

                        </p>

                    </div>

                @endif

                @if(in_array($payment->status, ['verified', 'rejected'], true))
                    <div class="payment-review-information">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-clock-history me-2"></i>
                            Informasi Pemeriksaan
                        </h6>

                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <span class="text-muted small">Diperiksa oleh</span>
                            <strong class="small text-end">{{ $payment->reviewer?->name ?? '-' }}</strong>
                        </div>

                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <span class="text-muted small">Waktu pemeriksaan</span>
                            <strong class="small text-end">{{ $payment->reviewed_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                        </div>

                        @if($payment->status === 'rejected')
                            <hr>
                            <div class="fw-semibold small mb-2">Alasan penolakan</div>
                            <div class="rejection-reason">{{ $payment->rejection_reason ?? '-' }}</div>
                        @endif
                    </div>
                @endif

                @if($payment->notes)

                    <hr>

                    <small class="text-muted-custom">

                        Catatan Pembayaran

                    </small>

                    <p class="payment-notes mt-2 mb-0">

                        {{ $payment->notes }}

                    </p>

                @endif

            </section>

        </div>

    </div>
    @if($canReview)

        <div class="modal fade payment-review-modal"
            id="verifyPaymentModal"
            tabindex="-1"
            aria-labelledby="verifyPaymentTitle"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content">

                    <div class="modal-header border-0">

                        <h5 class="modal-title"
                            id="verifyPaymentTitle">
                            Verifikasi Pembayaran
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Tutup">
                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="review-modal-icon verify-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <h5 class="text-center mt-3">
                            Konfirmasi Verifikasi
                        </h5>

                        <p class="text-muted text-center">
                            Apakah kamu yakin bukti pembayaran
                            ini sudah sesuai?
                        </p>

                        <div class="review-summary">

                            <div class="d-flex justify-content-between gap-2 mb-2">

                                <span>Kode pemesanan</span>

                                <strong>
                                    {{ $booking->booking_code }}
                                </strong>

                            </div>

                            <div class="d-flex justify-content-between gap-2">

                                <span>Total pembayaran</span>

                                <strong>
                                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                </strong>

                            </div>

                        </div>

                        <div class="alert alert-warning small mt-3 mb-0">

                            Pembayaran ini merupakan simulasi lokal.
                            Verifikasi akan mengubah status pesanan
                            menjadi lunas dalam sistem simulasi.

                        </div>

                    </div>

                    <div class="modal-footer border-0">

                        <button type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal">

                            Batal

                        </button>

                        <form action="{{ route('admin.payments.verify', $payment) }}"
                            method="POST">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="btn btn-payment-verify"
                                    @disabled(!$hasProof)>

                                <i class="bi bi-check-circle me-1"></i>

                                Ya, Verifikasi

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @endif

    @if($canReview)

        <div class="modal fade payment-review-modal"
            id="rejectPaymentModal"
            tabindex="-1"
            aria-labelledby="rejectPaymentTitle"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content">

                    <form action="{{ route('admin.payments.reject', $payment) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="modal-header border-0">

                            <h5 class="modal-title"
                                id="rejectPaymentTitle">

                                Tolak Pembayaran

                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Tutup">
                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="review-modal-icon reject-icon">
                                <i class="bi bi-x-circle"></i>
                            </div>

                            <h5 class="text-center mt-3">
                                Konfirmasi Penolakan
                            </h5>

                            <p class="text-muted text-center">

                                Berikan alasan agar pelanggan dapat
                                mengetahui kesalahan pada bukti
                                pembayarannya.

                            </p>

                            <label for="rejection_reason"
                                class="form-label fw-semibold">

                                Alasan penolakan
                                <span class="text-danger">*</span>

                            </label>

                            <textarea name="rejection_reason"
                                    id="rejection_reason"
                                    class="form-control"
                                    rows="4"
                                    minlength="5"
                                    maxlength="1000"
                                    placeholder="Contoh: Bukti pembayaran tidak terbaca dengan jelas."
                                    required>{{ old('rejection_reason') }}</textarea>

                            <small class="text-muted">

                                Minimal 5 karakter dan maksimal
                                1000 karakter.

                            </small>

                            <div class="alert alert-warning small mt-3 mb-0">

                                Pelanggan dapat mengunggah ulang
                                bukti pembayaran selama batas
                                waktu masih berlaku.

                            </div>

                        </div>

                        <div class="modal-footer border-0">

                            <button type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal">

                                Batal

                            </button>

                            <button type="submit"
                                    class="btn btn-payment-reject">

                                <i class="bi bi-x-circle me-1"></i>

                                Ya, Tolak Pembayaran

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection

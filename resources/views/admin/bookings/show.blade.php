
@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')

    <a href="{{ route('admin.bookings.index') }}"
       class="btn btn-outline-secondary mb-4">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Daftar Pesanan

    </a>

    <div class="d-flex justify-content-between
                align-items-start flex-wrap gap-3 mb-4">

        <div>

            <div class="section-label">
                Verifikasi Penyewaan
            </div>

            <h1 class="page-title">
                Detail Pesanan
            </h1>

            <p class="text-muted-custom mb-0">
                {{ $booking->booking_code }}
            </p>

        </div>

        @include('admin.bookings.status', [
            'status' => $booking->status
        ])

    </div>

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    @if($booking->status === 'cancelled')

        <div class="alert alert-danger mb-4">

            <div class="fw-bold mb-2">

                <i class="bi bi-calendar-x me-2"></i>

                Pesanan Dibatalkan

            </div>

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

        </div>

    @endif

    @if($booking->status === 'waiting_payment'
        && $booking->start_date->isPast())

        <div class="alert alert-warning mb-4">

            <strong>Pembayaran Memerlukan Pemeriksaan</strong>

            <p class="mt-2 mb-2">

                Jadwal pengambilan kendaraan sudah terlewati,
                tetapi bukti pembayaran masih menunggu verifikasi.

                Pesanan tidak dibatalkan otomatis.

            </p>

            <a href="{{ route('admin.payments.index', [
                        'search' => $booking->booking_code
                    ]) }}"
            class="btn btn-sm btn-outline-dark">

                Periksa Pembayaran

            </a>

        </div>

    @endif

    <div class="row g-4 booking-detail">

        <div class="col-lg-8">

            <!-- Informasi Pelanggan -->

            <div class="admin-panel mb-4">

                <h2 class="panel-title mb-4">

                    <i class="bi bi-person me-2"></i>
                    Informasi Pelanggan

                </h2>

                <div class="booking-info-row">
                    <span>Nama Pelanggan</span>
                    <strong>{{ $booking->user->name }}</strong>
                </div>

                <div class="booking-info-row">
                    <span>Email</span>
                    <strong>{{ $booking->user->email }}</strong>
                </div>

                <div class="booking-info-row">
                    <span>Nomor Telepon</span>
                    <strong>{{ $booking->user->phone ?? '-' }}</strong>
                </div>

            </div>

            <!-- Informasi Kendaraan -->

            <div class="admin-panel mb-4">

                <h2 class="panel-title mb-4">

                    <i class="bi bi-car-front me-2"></i>
                    Informasi Kendaraan

                </h2>

                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="booking-car-image">

                        @if($booking->car->image &&
                            file_exists(public_path($booking->car->image)))

                            <img src="{{ asset($booking->car->image) }}"
                                 alt="{{ $booking->car->name }}">

                        @else

                            <i class="bi bi-car-front-fill"></i>

                        @endif

                    </div>

                    <div>

                        <div class="section-label">
                            {{ $booking->car->category->name }}
                        </div>

                        <h4 class="fw-bold mb-1">
                            {{ $booking->car->name }}
                        </h4>

                        <div class="text-muted-custom">
                            {{ $booking->car->plate_number }}
                        </div>

                    </div>

                </div>

                <div class="booking-info-row">
                    <span>Transmisi</span>
                    <strong>
                        {{ $booking->car->transmission === 'automatic'
                            ? 'Otomatis' : 'Manual' }}
                    </strong>
                </div>

                <div class="booking-info-row">
                    <span>Kapasitas</span>
                    <strong>{{ $booking->car->seats }} Kursi</strong>
                </div>

            </div>

            <!-- Jadwal Penyewaan -->

            <div class="admin-panel mb-4">

                <h2 class="panel-title mb-4">

                    <i class="bi bi-calendar3 me-2"></i>
                    Jadwal Penyewaan

                </h2>

                <div class="booking-info-row">
                    <span>Lokasi Pengambilan</span>
                    <strong>{{ $booking->pickup_location }}</strong>
                </div>

                <div class="booking-info-row">
                    <span>Tanggal Pengambilan</span>
                    <strong>
                        {{ $booking->start_date->format('d/m/Y H:i') }}
                    </strong>
                </div>

                <div class="booking-info-row">
                    <span>Tanggal Pengembalian</span>
                    <strong>
                        {{ $booking->end_date->format('d/m/Y H:i') }}
                    </strong>
                </div>

                <div class="booking-info-row">
                    <span>Durasi Penyewaan</span>
                    <strong>{{ $booking->duration }} Hari</strong>
                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <!-- Rincian Biaya -->

            <div class="admin-panel mb-4">

                <h2 class="panel-title mb-4">
                    Rincian Biaya
                </h2>

                <div class="booking-info-row">

                    <span>Harga per Hari</span>

                    <strong>
                        Rp{{ number_format(
                            $booking->price_per_day, 0, ',', '.'
                        ) }}
                    </strong>

                </div>

                <div class="booking-info-row">

                    <span>Durasi</span>

                    <strong>
                        {{ $booking->duration }} Hari
                    </strong>

                </div>

                <hr>

                <div class="text-muted-custom mb-2">
                    Total Biaya Sewa
                </div>

                <h3 class="booking-total-price">

                    Rp{{ number_format(
                        $booking->total_price, 0, ',', '.'
                    ) }}

                </h3>

            </div>

            @include('admin.bookings.handover')

            @if(in_array($booking->status, ['ongoing', 'completed'], true))
                <section class="admin-panel mt-3">
                    <h2 class="h5">Pengembalian kendaraan</h2>
                    <a class="btn btn-dark w-100" href="{{ route('admin.returns.show', $booking) }}">
                        {{ $booking->status === 'ongoing' ? 'Proses pengembalian' : 'Lihat pengembalian' }}
                    </a>
                </section>
            @endif

            <!-- Verifikasi Administrator -->

            <div class="admin-panel">

                <h2 class="panel-title mb-3">
                    Verifikasi Pesanan
                </h2>

                @if($booking->status === 'pending')

                    <p class="text-muted-custom small">

                        Periksa informasi pelanggan, kendaraan,
                        dan jadwal sebelum menyetujui pesanan.

                    </p>

                    <form method="POST"
                          action="{{ route('admin.bookings.approve', $booking) }}">

                        @csrf
                        @method('PATCH')

                        <label class="form-label">
                            Catatan Administrator
                        </label>

                        <textarea name="admin_notes"
                                  class="form-control mb-3"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Masukkan catatan...">{{ old('admin_notes') }}</textarea>

                        <button type="submit"
                                class="btn btn-success w-100 mb-2"
                                onclick="return confirm('Setujui pesanan ini?')">

                            <i class="bi bi-check-circle me-2"></i>
                            Setujui Pesanan

                        </button>

                        <button type="submit"
                                formaction="{{ route('admin.bookings.reject', $booking) }}"
                                class="btn btn-outline-danger w-100"
                                onclick="return confirm('Tolak pesanan ini? Pastikan alasan penolakan sudah diisi.')">

                            <i class="bi bi-x-circle me-2"></i>
                            Tolak Pesanan

                        </button>

                    </form>

                @else

                    <div class="alert alert-info">
                        Pesanan ini sudah tidak menunggu persetujuan.
                    </div>

                    <div class="mb-3">

                        <div class="text-muted-custom small">
                            Status Pesanan
                        </div>

                        @include('admin.bookings.status', [
                            'status' => $booking->status
                        ])

                    </div>

                    @if($booking->approved_at)

                        <div class="mb-3">

                            <div class="text-muted-custom small">
                                Waktu Persetujuan
                            </div>

                            <strong>
                                {{ $booking->approved_at->format('d/m/Y H:i') }}
                            </strong>

                        </div>

                    @endif

                    @if($booking->payment_deadline)

                        <div class="mb-3">

                            <div class="text-muted-custom small">
                                Batas Pembayaran
                            </div>

                            <strong>
                                {{ $booking->payment_deadline->format('d/m/Y H:i') }}
                            </strong>

                        </div>

                    @endif

                    <div class="text-muted-custom small mb-1">
                        Catatan Administrator
                    </div>

                    <p class="mb-0">
                        {{ $booking->admin_notes ?? 'Tidak ada catatan.' }}
                    </p>

                @endif

            </div>

        </div>

    </div>

@endsection

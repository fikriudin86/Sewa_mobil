@extends('layouts.admin')

@section('title', 'Data Pembayaran')

@section('content')

<div class="payment-admin-page payment-admin-index">

        <!-- Judul halaman -->
        <div class="mb-4">

            <div class="section-label">
                Manajemen Pembayaran
            </div>

            <h1 class="page-title">
                Data Pembayaran
            </h1>

            <p class="text-muted-custom">
                Kelola pembayaran penyewaan kendaraan pelanggan.
            </p>

        </div>

        <!-- Statistik pembayaran -->
        @php
            $statistics = [
                [
                    'label' => 'Total Pembayaran',
                    'value' => $totalPayments,
                    'icon' => 'wallet2'
                ],
                [
                    'label' => 'Menunggu Verifikasi',
                    'value' => $pendingPayments,
                    'icon' => 'clock-history'
                ],
                [
                    'label' => 'Terverifikasi',
                    'value' => $verifiedPayments,
                    'icon' => 'check-circle'
                ],
                [
                    'label' => 'Ditolak',
                    'value' => $rejectedPayments,
                    'icon' => 'x-circle'
                ],
            ];
        @endphp

        <div class="row g-3 mb-4">

            @foreach($statistics as $stat)

                <div class="col-6 col-xl-3">

                    <div class="stat-card payment-stat-card h-100
                        payment-stat-{{ $loop->index }}">

                        <div class="stat-icon">

                            <i class="bi bi-{{ $stat['icon'] }}"></i>

                        </div>

                        <div class="stat-label mt-3">

                            {{ $stat['label'] }}

                        </div>

                        <div class="stat-value">

                            {{ $stat['value'] }}

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- Pencarian dan filter -->
        <div class="admin-panel mb-4">

            <form action="{{ route('admin.payments.index') }}"
                method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">

                        <label class="form-label">
                            Cari Pembayaran
                        </label>

                        <input type="text"
                            name="search"
                            class="form-control"
                            maxlength="100"
                            value="{{ request('search') }}"
                            placeholder="Kode booking, pelanggan, kendaraan">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Status Pembayaran
                        </label>

                        <select name="status"
                                class="form-select">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="pending"
                                @selected(request('status') === 'pending')>

                                Menunggu Verifikasi

                            </option>

                            <option value="verified"
                                @selected(request('status') === 'verified')>

                                Terverifikasi

                            </option>

                            <option value="rejected"
                                @selected(request('status') === 'rejected')>

                                Ditolak

                            </option>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <div class="d-flex gap-2">

                            <a href="{{ route('admin.payments.index') }}"
                            class="btn btn-outline-secondary">

                                Reset

                            </a>

                            <button type="submit"
                                    class="btn btn-primary-custom flex-grow-1">

                                <i class="bi bi-search me-1"></i>
                                Cari

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

        <!-- Daftar pembayaran -->
        <div class="admin-panel">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2 mb-3">

                <h2 class="panel-title mb-0">
                    Daftar Pembayaran
                </h2>

                <span class="text-muted-custom">
                    {{ $payments->total() }} pembayaran
                </span>

            </div>

            <div class="table-responsive">

                <table class="table payment-table align-middle">

                    <thead>

                        <tr>
                            <th>No.</th>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Nominal</th>
                            <th>Tanggal Upload</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td>
                                    {{ $payments->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">

                                    {{ $payment->booking->booking_code }}

                                    <div class="small text-muted-custom">
                                        #PAY-{{ $payment->id }}
                                    </div>

                                </td>

                                <td>

                                    {{ $payment->booking->user->name }}

                                </td>

                                <td>

                                    {{ $payment->booking->car->name }}

                                </td>

                                <td>

                                    <div class="fw-bold">

                                        Rp{{ number_format(
                                            $payment->amount,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </div>

                                    <small class="text-muted-custom">
                                        Transfer Bank
                                    </small>

                                    @if($payment->is_simulation)

                                        <span class="badge text-bg-secondary">
                                            Simulasi
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{ $payment->created_at->format('d/m/Y H:i') }}

                                </td>

                                <td>

                                    @switch($payment->status)

                                        @case('pending')

                                            <span class="badge text-bg-warning">
                                                Menunggu Verifikasi
                                            </span>

                                            @break

                                        @case('verified')

                                            <span class="badge text-bg-success">
                                                Terverifikasi
                                            </span>

                                            @break

                                        @case('rejected')

                                            <span class="badge text-bg-danger">
                                                Ditolak
                                            </span>

                                            @break

                                        @default

                                            <span class="badge text-bg-secondary">
                                                Tidak Diketahui
                                            </span>

                                    @endswitch

                                </td>

                                <td>

                                <a href="{{ route('admin.payments.show', $payment) }}"
                                class="btn btn-sm payment-detail-button">

                                    <i class="bi bi-eye me-1"></i>

                                    Lihat Detail

                                </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center py-5">

                                    <i class="bi bi-wallet2 fs-1
                                            text-muted"></i>

                                    <h5 class="mt-3">
                                        Pembayaran tidak ditemukan
                                    </h5>

                                    <p class="text-muted-custom mb-0">
                                        Belum ada pembayaran atau hasil pencarian tidak tersedia.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $payments->links('pagination::bootstrap-5') }}

            </div>

        </div>

</div>

@endsection

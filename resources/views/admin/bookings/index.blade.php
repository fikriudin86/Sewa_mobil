
@extends('layouts.admin')

@section('title', 'Data Pesanan')

@section('content')

    <div class="mb-4">

        <div class="section-label">
            Manajemen Penyewaan
        </div>

        <h1 class="page-title">
            Data Pesanan
        </h1>

        <p class="text-muted-custom">
            Kelola dan verifikasi pemesanan kendaraan pelanggan.
        </p>

    </div>

    <!-- Statistik Pesanan -->

    <div class="row g-3 mb-4">

        @php
            $statistics = [
                [
                    'label' => 'Total Pesanan',
                    'value' => $totalBookings,
                    'icon' => 'clipboard-check'
                ],
                [
                    'label' => 'Menunggu Persetujuan',
                    'value' => $pendingBookings,
                    'icon' => 'clock-history'
                ],
                [
                    'label' => 'Disetujui / Lanjutan',
                    'value' => $approvedBookings,
                    'icon' => 'check-circle'
                ],
                [
                    'label' => 'Ditolak',
                    'value' => $rejectedBookings,
                    'icon' => 'x-circle'
                ],
            ];
        @endphp

        @foreach($statistics as $stat)

            <div class="col-6 col-xl-3">

                <div class="stat-card h-100">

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

    <!-- Pencarian dan Filter -->

    <div class="admin-panel mb-4">

        <form action="{{ route('admin.bookings.index') }}"
              method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-6">

                    <label class="form-label">
                        Cari Pesanan
                    </label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Kode booking, pelanggan, kendaraan">

                </div>

                <div class="col-md-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="">
                            Semua Status
                        </option>

                        @foreach([
                            'pending' => 'Menunggu Persetujuan',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'waiting_payment' => 'Menunggu Verifikasi',
                            'paid' => 'Sudah Dibayar',
                            'ongoing' => 'Sedang Disewa',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan'
                        ] as $value => $label)

                            <option value="{{ $value }}"
                                @selected(request('status') === $value)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-3">

                    <div class="d-flex gap-2">

                        <a href="{{ route('admin.bookings.index') }}"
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

    <!-- Tabel Pesanan -->

    <div class="admin-panel">

        <div class="d-flex justify-content-between
                    align-items-center mb-3">

            <h2 class="panel-title mb-0">
                Daftar Pesanan
            </h2>

            <span class="text-muted-custom">
                {{ $bookings->total() }} pesanan
            </span>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Jadwal Sewa</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($bookings as $booking)

                        <tr>

                            <td>
                                {{ $bookings->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $booking->booking_code }}
                            </td>

                            <td>

                                {{ $booking->user->name }}

                                <div class="small text-muted-custom">
                                    {{ $booking->user->email }}
                                </div>

                            </td>

                            <td>
                                {{ $booking->car->name }}
                            </td>

                            <td>

                                <div>
                                    {{ $booking->start_date->format('d/m/Y H:i') }}
                                </div>

                                <div class="small text-muted-custom">
                                    s/d {{ $booking->end_date->format('d/m/Y H:i') }}
                                </div>

                            </td>

                            <td class="fw-semibold text-nowrap">

                                Rp{{ number_format(
                                    $booking->total_price, 0, ',', '.'
                                ) }}

                            </td>

                            <td>

                                @include('admin.bookings.status', [
                                    'status' => $booking->status
                                ])

                            </td>

                            <td>

                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                   class="btn btn-primary-custom btn-sm text-nowrap">

                                    <i class="bi bi-eye me-1"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-clipboard-x fs-1"></i>

                                <h5 class="mt-3">
                                    Pesanan tidak ditemukan
                                </h5>

                                <p class="text-muted-custom mb-0">
                                    Belum ada pesanan yang sesuai dengan pencarian.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $bookings->links('pagination::bootstrap-5') }}

        </div>

    </div>

@endsection

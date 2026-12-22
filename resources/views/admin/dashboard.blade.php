@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="welcome-banner">
    <div>
        <h1 class="page-title">Selamat datang, {{ auth()->user()->name }}!</h1>
        <p class="text-muted-custom mb-0">Pantau armada, transaksi, dan aktivitas penyewaan.</p>
    </div>
    <i class="bi bi-car-front-fill welcome-icon"></i>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Total mobil', $totalCars, 'bi-car-front', route('admin.cars.index')],
        ['Mobil tersedia', $fleet->get('available', 0), 'bi-check-circle', route('admin.cars.index')],
        ['Total pesanan', $totalBookings, 'bi-clipboard-check', route('admin.bookings.index')],
        ['Total pelanggan', $totalCustomers, 'bi-people', route('admin.customers.index')],
    ] as [$label, $value, $icon, $url])
        <div class="col-6 col-xl-3">
            <a href="{{ $url }}" class="stat-card report-stat-link">
                <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                <div class="stat-label">{{ $label }}</div>
                <h2 class="stat-value">{{ $value }}</h2>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <section class="admin-panel h-100">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <h2 class="panel-title mb-0">Aktivitas operasional</h2>
                <span class="text-muted-custom small">Saat ini</span>
            </div>
            <div class="dashboard-action-list">
                @foreach([
                    ['Pesanan menunggu persetujuan', $bookingStatuses->get('pending', 0), route('admin.bookings.index'), 'bi-clipboard'],
                    ['Pembayaran menunggu verifikasi', $pendingPayments, route('admin.payments.index'), 'bi-wallet2'],
                    ['Menunggu serah terima', $bookingStatuses->get('paid', 0), route('admin.handovers.index'), 'bi-key'],
                    ['Kendaraan terlambat kembali', $overdue, route('admin.returns.index', ['status'=>'overdue']), 'bi-clock-history'],
                ] as [$label, $count, $url, $icon])
                    <a href="{{ $url }}">
                        <i class="bi {{ $icon }}"></i><span>{{ $label }}</span>
                        <strong>{{ $count }}</strong><i class="bi bi-chevron-right"></i>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="admin-panel h-100">
            <h2 class="panel-title">Status armada</h2>
            @foreach([
                ['Tersedia', 'available', 'fleet-available'],
                ['Disewa', 'rented', 'fleet-rented'],
                ['Pemeliharaan', 'maintenance', 'fleet-maintenance'],
            ] as [$label, $status, $class])
                @php
                    $count = (int) $fleet->get($status, 0);
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ $label }}</span><strong>{{ $count }} unit</strong>
                    </div>
                    <div class="report-track" aria-label="{{ $label }}: {{ $count }} unit">
                        <span class="{{ $class }}" style="width: {{ $totalCars ? 100*$count/$totalCars : 0 }}%"></span>
                    </div>
                </div>
            @endforeach
            <small class="text-muted">Status fisik saat ini, bukan jaminan tersedia untuk semua tanggal.</small>
        </section>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <h2 class="panel-title mb-0">Ringkasan bulan berjalan</h2>
    <a class="btn btn-outline-dark btn-sm" href="{{ route('admin.reports.index') }}">
        Lihat laporan <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
<div class="row g-3 mb-4">
    @foreach([
        ['Pesanan dibuat', $current['bookings'], false],
        ['Pembayaran terverifikasi (simulasi)', $current['simulation'], true],
        ['Terverifikasi non-simulasi (bukan kas)', $current['non_simulation'], true],
        ['Denda diselesaikan (simulasi)', $current['settled_fine'], true],
    ] as [$label, $value, $money])
        <div class="col-sm-6 col-xl-3">
            <div class="admin-panel h-100 report-metric">
                <small>{{ $label }}</small>
                <strong>{{ $money ? 'Rp'.number_format($value, 2, ',', '.') : number_format($value, 0, ',', '.') }}</strong>
            </div>
        </div>
    @endforeach
</div>
<div class="alert alert-warning">
    Denda belum diselesaikan (seluruh periode): <strong>Rp{{ number_format($pendingFine, 2, ',', '.') }}</strong>.
    Nominal verifikasi dan denda simulasi bukan penerimaan uang nyata.
</div>

@php
    $maxBookings = max(1, max(array_column($monthly, 'bookings')));
    $maxAmount = max(1, max(array_column($monthly, 'simulation')), max(array_column($monthly, 'non_simulation')));
@endphp
<div class="row g-3 mb-4">
    <div class="col-xl-6">
        <section class="admin-panel h-100">
            <h2 class="panel-title">Grafik pesanan</h2>
            <p class="text-muted-custom small">Enam bulan terakhir berdasarkan tanggal dibuat.</p>
            @foreach($monthly as $month)
                <div class="report-chart-row">
                    <span>{{ $month['label'] }}</span>
                    <div class="report-track"><span class="chart-booking" style="width: {{ 100*$month['bookings']/$maxBookings }}%"></span></div>
                    <strong>{{ $month['bookings'] }}</strong>
                </div>
            @endforeach
        </section>
    </div>
    <div class="col-xl-6">
        <section class="admin-panel h-100">
            <h2 class="panel-title">Grafik verifikasi pembayaran</h2>
            <p class="text-muted-custom small">Berdasarkan waktu verifikasi, bukan pendapatan kas.</p>
            <div class="report-legend mb-3"><span><i class="chart-simulation"></i>Simulasi</span><span><i class="chart-non-simulation"></i>Non-simulasi</span></div>
            @foreach($monthly as $month)
                <div class="mb-3">
                    <div class="small fw-semibold mb-1">{{ $month['label'] }}</div>
                    <div class="report-money-row">
                        <div class="report-track"><span class="chart-simulation" style="width: {{ 100*$month['simulation']/$maxAmount }}%"></span></div>
                        <small>Rp{{ number_format($month['simulation'], 2, ',', '.') }}</small>
                    </div>
                    <div class="report-money-row">
                        <div class="report-track"><span class="chart-non-simulation" style="width: {{ 100*$month['non_simulation']/$maxAmount }}%"></span></div>
                        <small>Rp{{ number_format($month['non_simulation'], 2, ',', '.') }}</small>
                    </div>
                </div>
            @endforeach
        </section>
    </div>
</div>
<div class="row g-3">
    <div class="col-xl-4">
        <section class="admin-panel h-100">
            <h2 class="panel-title">Status pesanan</h2>
            <div class="report-status-list">
                @foreach($statusLabels as $status => $label)
                    <div><span>{{ $label }}</span><strong>{{ $bookingStatuses->get($status, 0) }}</strong></div>
                @endforeach
            </div>
        </section>
    </div>
    <div class="col-xl-8">
        <section class="admin-panel h-100">
            <h2 class="panel-title">Pesanan terbaru</h2>
            <div class="table-responsive">
                <table class="table align-middle report-table">
                    <thead><tr><th>Kode</th><th>Pelanggan / Mobil</th><th>Status</th><th>Detail</th></tr></thead>
                    <tbody>
                        @forelse($recentBookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_code }}<br><small>{{ $booking->created_at?->format('d/m/Y H:i') }}</small></td>
                                <td>{{ $booking->user->name }}<br><small>{{ $booking->car->name }}</small></td>
                                <td>{{ $statusLabels[$booking->status] ?? $booking->status }}</td>
                                <td><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.bookings.show', $booking) }}">Lihat</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection

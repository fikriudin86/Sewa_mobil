@extends('layouts.admin')

@section('title', 'Serah Terima Kendaraan')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Serah Terima Kendaraan</h1>
        <p class="text-muted-custom">Kelola pengambilan kendaraan setelah pembayaran terverifikasi.</p>
    </div>

    <div class="alert alert-warning">
        <i class="bi bi-info-circle me-2"></i>Modul pengambilan saat ini menggunakan pembayaran simulasi lokal.
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Menunggu pengambilan', $paidCount, 'bi-key'],
            ['Sedang disewa', $ongoingCount, 'bi-car-front'],
            ['Selesai', $completedCount, 'bi-check-circle'],
        ] as [$label, $count, $icon])
            <div class="col-12 col-md-4">
                <div class="admin-panel handover-stat">
                    <i class="bi {{ $icon }} handover-stat-icon"></i>
                    <div><div class="text-muted-custom">{{ $label }}</div>
                    <h3 class="mb-0">{{ $count }}</h3></div>
                </div>
            </div>
        @endforeach
    </div>

    <section class="admin-panel">
        <form method="GET" action="{{ route('admin.handovers.index') }}" class="row g-2 mb-4">
            <div class="col-md-7">
                <label for="search" class="form-label">Pencarian</label>
                <input name="search" id="search" class="form-control" maxlength="100"
                       value="{{ request('search') }}" placeholder="Kode pesanan, pelanggan, mobil">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="paid" @selected(request('status') === 'paid')>Menunggu pengambilan</option>
                    <option value="ongoing" @selected(request('status') === 'ongoing')>Sedang disewa</option>
                    <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button class="btn btn-dark flex-grow-1" type="submit">Cari</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.handovers.index') }}" aria-label="Reset pencarian"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="table-responsive">
            <table class="table align-middle handover-table">
                <thead><tr>
                    <th>Pesanan</th><th>Kendaraan</th><th>Jadwal sewa</th><th>Status</th><th>Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong><br><small>{{ $booking->user->name }}</small></td>
                        <td>{{ $booking->car->name }}<br><small>{{ $booking->car->plate_number }}</small></td>
                        <td>{{ $booking->start_date->format('d/m/Y H:i') }}<br><small>s.d. {{ $booking->end_date->format('d/m/Y H:i') }}</small></td>
                        <td>
                            @if($booking->status === 'paid')
                                @if($booking->end_date->lte(now()))
                                    <span class="badge text-bg-danger">Jadwal terlewati</span>
                                @elseif($booking->start_date->isFuture())
                                    <span class="badge text-bg-secondary">Belum waktunya</span>
                                @else
                                    <span class="badge text-bg-warning">Menunggu pengambilan</span>
                                @endif
                            @elseif($booking->status === 'ongoing')
                                <span class="badge text-bg-success">Sedang disewa</span>
                            @else
                                <span class="badge text-bg-secondary">Selesai</span>
                            @endif
                            @if($booking->latestPayment?->is_simulation)
                                <div><small>Simulasi</small></div>
                            @endif
                        </td>
                        <td><a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-dark">Lihat Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-5 text-center text-muted">
                        <i class="bi bi-car-front fs-2"></i>
                        <div>Belum ada pesanan untuk serah terima.</div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links('pagination::bootstrap-5') }}
    </section>
@endsection

@extends('layouts.admin')

@section('title', 'Pengembalian Kendaraan')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Pengembalian Kendaraan</h1>
        <p class="text-muted-custom">Kelola penerimaan mobil, kondisi kendaraan, dan denda keterlambatan.</p>
    </div>
    <div class="alert alert-warning">
        <i class="bi bi-info-circle me-2"></i>Pengembalian dan pembayaran denda pada modul ini merupakan simulasi lokal.
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Sedang disewa', $ongoingCount, 'bi-car-front', 'ongoing'],
            ['Terlambat (bagian dari sedang disewa)', $overdueCount, 'bi-clock-history', 'overdue'],
            ['Selesai', $completedCount, 'bi-check-circle', 'completed'],
        ] as [$label, $count, $icon, $filter])
            <div class="col-md-4">
                <a class="admin-panel return-stat" href="{{ route('admin.returns.index', ['status' => $filter]) }}">
                    <i class="bi {{ $icon }}"></i>
                    <div><small>{{ $label }}</small><h3 class="mb-0">{{ $count }}</h3></div>
                </a>
            </div>
        @endforeach
    </div>

    <section class="admin-panel">
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="GET" action="{{ route('admin.returns.index') }}" class="row g-2 mb-4">
            <div class="col-md-6">
                <label class="form-label" for="search">Pencarian</label>
                <input class="form-control" name="search" id="search" maxlength="100"
                       placeholder="Kode pesanan, pelanggan, mobil" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="ongoing" @selected(request('status') === 'ongoing')>Sedang disewa</option>
                    <option value="overdue" @selected(request('status') === 'overdue')>Terlambat</option>
                    <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">Cari</button>
                <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary" aria-label="Reset"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle return-table">
                <thead><tr>
                    <th>Pesanan</th><th>Mobil</th><th>Batas kembali</th><th>Status</th><th>Denda tercatat</th><th>Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->booking_code }}</strong><br><small>{{ $booking->user->name }}</small></td>
                            <td>{{ $booking->car->name }}<br><small>{{ $booking->car->plate_number }}</small></td>
                            <td>{{ $booking->end_date->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($booking->status === 'completed')
                                    <span class="badge text-bg-success">Selesai</span>
                                @elseif($booking->end_date->lt($now))
                                    <span class="badge text-bg-danger">Terlambat</span>
                                @else
                                    <span class="badge text-bg-primary">Sedang disewa</span>
                                @endif
                            </td>
                            <td>
                                @if($booking->carReturn)
                                    <strong>Rp{{ number_format($booking->carReturn->late_fee, 0, ',', '.') }}</strong><br>
                                    <small>{{ $booking->carReturn->late_fee_label }}</small>
                                @else
                                    <span class="text-muted">Belum tercatat</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.returns.show', $booking) }}" class="btn btn-sm btn-outline-dark">
                                {{ $booking->status === 'ongoing' ? 'Proses kembali' : 'Lihat detail' }}
                            </a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5">Belum ada pengembalian yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $bookings->links('pagination::bootstrap-5') }}
    </section>
@endsection

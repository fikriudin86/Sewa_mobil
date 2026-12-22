@extends('layouts.admin')

@section('title', 'Laporan Administrator')

@section('content')
<div class="report-page">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h1 class="page-title">Laporan {{ \App\Services\ReportService::TYPES[$type] }}</h1>
            <p class="text-muted-custom mb-0">{{ $reports->basis($type) }} · {{ $filters['from'] }} sampai {{ $filters['to'] }} (WIB)</p>
        </div>
        <div class="d-flex gap-2 flex-wrap no-print">
            @if($printMode)
                <a class="btn btn-outline-dark" href="{{ route('admin.reports.index', $filters) }}">Kembali</a>
                <button class="btn btn-dark" type="button" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak / PDF</button>
            @else
                <a class="btn btn-outline-dark" href="{{ route('admin.reports.print', $filters) }}"><i class="bi bi-printer me-1"></i>Cetak / PDF</a>
            @endif
            <a class="btn btn-success" href="{{ route('admin.reports.export', $filters) }}"><i class="bi bi-download me-1"></i>Ekspor CSV</a>
        </div>
    </div>

    @unless($printMode)
        <section class="admin-panel mb-4 no-print">
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="type" class="form-label">Jenis laporan</label>
                    <select class="form-select" name="type" id="type">
                        @foreach(\App\Services\ReportService::TYPES as $key => $name)
                            <option value="{{ $key }}" @selected($type === $key)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="from" class="form-label">Dari tanggal</label>
                    <input type="date" class="form-control" name="from" id="from" value="{{ $filters['from'] }}" required>
                </div>
                <div class="col-6 col-md-3">
                    <label for="to" class="form-label">Sampai tanggal</label>
                    <input type="date" class="form-control" name="to" id="to" value="{{ $filters['to'] }}" required>
                </div>
                <div class="col-md-2"><button class="btn btn-dark w-100" type="submit">Tampilkan</button></div>
            </form>
            <small class="text-muted d-block mt-2">Tanggal akhir termasuk dalam laporan. Maksimal 366 hari.</small>
        </section>
    @endunless

    <div class="alert alert-light border">
        Status dan nominal memakai data terkini saat laporan dibuka, bukan rekonstruksi status di akhir periode.
        Pembayaran dan denda simulasi tidak dihitung sebagai kas nyata.
        @if($type === 'payments')
            Setiap pengiriman bukti adalah satu catatan; bukti ulang dapat memiliki ID berbeda.
        @elseif($type === 'fines')
            Hanya pengembalian dengan nominal denda lebih dari nol.
        @endif
    </div>

    <div class="row g-3 mb-4 report-summary">
        @foreach($summary as $card)
            <div class="col-sm-6 col-xl-3">
                <div class="admin-panel report-metric h-100">
                    <small>{{ $card['label'] }}</small>
                    <strong>{{ $card['money'] ? 'Rp'.number_format($card['value'], 2, ',', '.') : number_format($card['value'], 0, ',', '.') }}</strong>
                </div>
            </div>
        @endforeach
    </div>

    <section class="admin-panel report-results">
        <h2 class="panel-title">Rincian laporan</h2>
        @if($printMode)
            <p>Menampilkan {{ $rows->count() }} dari {{ $total }} catatan.</p>
            @if($total > 500)
                <div class="alert alert-warning">Pratinjau cetak dibatasi 500 catatan terbaru. Untuk cetak lengkap, persempit periode atau ekspor seluruh data CSV.</div>
            @endif
        @else
            <p class="text-muted-custom">{{ $total }} catatan ditemukan.</p>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered align-middle report-table">
                <thead><tr>@foreach($reports->columns($type) as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
                <tbody>
                    @forelse($rows as $record)
                        <tr>@foreach($reports->row($type, $record) as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                    @empty
                        <tr><td colspan="{{ count($reports->columns($type)) }}" class="text-center py-4">Tidak ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @unless($printMode)
            <div class="no-print">{{ $rows->links('pagination::bootstrap-5') }}</div>
        @endunless
    </section>
</div>
@endsection

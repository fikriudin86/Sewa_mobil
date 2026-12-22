@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
<div class="mb-4">
    <h1 class="page-title">Data Pelanggan</h1>
    <p class="text-muted-custom">Daftar akun pelanggan terdaftar dan jumlah pesanan.</p>
</div>
<section class="admin-panel">
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form class="row g-2 mb-4" method="GET" action="{{ route('admin.customers.index') }}">
        <div class="col-md-8">
            <label for="search" class="form-label">Cari nama atau email</label>
            <input id="search" name="search" class="form-control" maxlength="100" value="{{ $search }}">
        </div>
        <div class="col-md-4 d-flex align-items-end gap-2">
            <button class="btn btn-dark" type="submit">Cari</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.customers.index') }}">Reset</a>
        </div>
    </form>
    <p class="text-muted-custom">{{ $customers->total() }} pelanggan ditemukan.</p>
    <div class="table-responsive">
        <table class="table align-middle report-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Terdaftar</th><th>Jumlah pesanan</th></tr></thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ $customer->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $customer->bookings_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5">Tidak ada pelanggan yang sesuai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $customers->links('pagination::bootstrap-5') }}
</section>
@endsection

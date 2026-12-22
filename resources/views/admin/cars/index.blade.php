
@extends('layouts.admin')

@section('title', 'Data Mobil')

@section('content')

    <!-- Judul Halaman -->
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <div class="section-label mb-2">
                MANAJEMEN ARMADA
            </div>

            <h1 class="page-title">
                Data Mobil
            </h1>

            <p class="text-muted-custom mb-0">
                Kelola seluruh kendaraan rental.
            </p>
        </div>

        <a href="{{ route('admin.cars.create') }}"
           class="btn btn-primary-custom">

            <i class="bi bi-plus-lg me-2"></i>
            Tambah Mobil

        </a>

    </div>

    <!-- Pesan Error -->
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    <!-- Filter Kendaraan -->
    <div class="admin-panel mb-4">

        <form action="{{ route('admin.cars.index') }}"
              method="GET">

            <div class="row g-3">

                <!-- Pencarian -->
                <div class="col-lg-4">

                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Cari nama atau plat mobil">

                </div>

                <!-- Filter Kategori -->
                <div class="col-lg-3">

                    <select name="category_id"
                            class="form-select">

                        <option value="">
                            Semua kategori
                        </option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                @selected(request('category_id') == $category->id)>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Filter Status -->
                <div class="col-lg-3">

                    <select name="status"
                            class="form-select">

                        <option value="">
                            Semua status
                        </option>

                        <option value="available"
                            @selected(request('status') === 'available')>

                            Tersedia

                        </option>

                        <option value="rented"
                            @selected(request('status') === 'rented')>

                            Disewa

                        </option>

                        <option value="maintenance"
                            @selected(request('status') === 'maintenance')>

                            Perawatan

                        </option>

                    </select>

                </div>

                <!-- Tombol Pencarian -->
                <div class="col-lg-2">

                    <button type="submit"
                            class="btn btn-primary-custom w-100">

                        <i class="bi bi-search me-1"></i>
                        Cari

                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- Daftar Kendaraan -->
    <div class="admin-panel">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>
                        <th>Foto</th>
                        <th>Nama Mobil</th>
                        <th>Nomor Polisi</th>
                        <th>Kategori</th>
                        <th>Transmisi</th>
                        <th>Kursi</th>
                        <th>Harga/Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($cars as $car)

                        <tr>

                            <!-- Foto Mobil -->
                            <td>

                                @if($car->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($car->image))

                                    <img src="{{ asset('storage/' . $car->image) }}"
                                         alt="{{ $car->name }}"
                                         class="car-table-image">

                                @else

                                    <div class="car-image-placeholder">

                                        <i class="bi bi-car-front-fill"></i>

                                    </div>

                                @endif

                            </td>

                            <!-- Nama Mobil -->
                            <td class="fw-bold">
                                {{ $car->name }}
                            </td>

                            <!-- Nomor Polisi -->
                            <td>
                                {{ $car->plate_number }}
                            </td>

                            <!-- Kategori -->
                            <td>
                                {{ $car->category->name ?? '-' }}
                            </td>

                            <!-- Transmisi -->
                            <td>

                                {{ $car->transmission === 'automatic'
                                    ? 'Otomatis'
                                    : 'Manual' }}

                            </td>

                            <!-- Jumlah Kursi -->
                            <td>
                                {{ $car->seats }}
                            </td>

                            <!-- Harga Sewa -->
                            <td class="text-nowrap">

                                Rp {{ number_format($car->price_per_day, 0, ',', '.') }}

                            </td>

                            <!-- Status Kendaraan -->
                            <td>

                                @if($car->status === 'available')

                                    <span class="status-pill status-available">

                                        Tersedia

                                    </span>

                                @elseif($car->status === 'rented')

                                    <span class="status-pill status-rented">

                                        Disewa

                                    </span>

                                @else

                                    <span class="status-pill status-maintenance">

                                        Perawatan

                                    </span>

                                @endif

                            </td>

                            <!-- Tombol Aksi -->
                            <td>

                                <div class="d-flex gap-2">

                                    <!-- Edit -->
                                    <a href="{{ route('admin.cars.edit', $car) }}"
                                       class="btn btn-outline-secondary btn-sm"
                                       title="Edit mobil">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <!-- Hapus -->
                                    <form action="{{ route('admin.cars.destroy', $car) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus mobil ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Hapus mobil">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9">

                                <div class="empty-state">

                                    <i class="bi bi-car-front"></i>

                                    Data mobil tidak ditemukan.

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-3">

            {{ $cars->links('pagination::bootstrap-5') }}

        </div>

    </div>

@endsection

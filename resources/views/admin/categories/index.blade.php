
@extends('layouts.admin')

@section('title', 'Kategori Mobil')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <div class="section-label mb-2">
            MANAJEMEN ARMADA
        </div>

        <h1 class="page-title">
            Kategori Mobil
        </h1>

        <p class="text-muted-custom mb-0">
            Kelola kategori kendaraan rental.
        </p>

    </div>

    <a href="{{ route('admin.categories.create') }}"
       class="btn btn-primary-custom">

        <i class="bi bi-plus-lg me-2"></i>
        Tambah Kategori

    </a>

</div>

@if(session('error'))

    <div class="alert alert-danger">
        {{ session('error') }}
    </div>

@endif

<div class="admin-panel mb-4">

    <form action="{{ route('admin.categories.index') }}"
          method="GET">

        <div class="row g-3">

            <div class="col-md-9">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama kategori..."
                       value="{{ request('search') }}">

            </div>

            <div class="col-md-3">

                <button type="submit"
                        class="btn btn-primary-custom w-100">

                    <i class="bi bi-search me-2"></i>
                    Cari

                </button>

            </div>

        </div>

    </form>

</div>

<div class="admin-panel">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Mobil</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td>
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <div class="category-icon">
                                    <i class="bi bi-layers-fill"></i>
                                </div>

                                <strong>
                                    {{ $category->name }}
                                </strong>

                            </div>

                        </td>

                        <td>
                            {{ $category->cars_count }} mobil
                        </td>

                        <td>
                            {{ $category->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="btn btn-outline-secondary btn-sm"
                                   title="Edit kategori">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                            title="Hapus kategori">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5">

                            <div class="empty-state">

                                <i class="bi bi-layers"></i>

                                Data kategori tidak ditemukan.

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection

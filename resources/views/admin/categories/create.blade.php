
@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<div class="mb-4">

    <a href="{{ route('admin.categories.index') }}"
       class="text-muted-custom">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Kategori

    </a>

    <div class="section-label mt-4 mb-2">
        MANAJEMEN ARMADA
    </div>

    <h1 class="page-title">
        Tambah Kategori
    </h1>

    <p class="text-muted-custom">
        Tambahkan kategori kendaraan baru.
    </p>

</div>

<div class="admin-panel">

    <form action="{{ route('admin.categories.store') }}"
          method="POST">

        @csrf

        @include('admin.categories.form')

    </form>

</div>

@endsection

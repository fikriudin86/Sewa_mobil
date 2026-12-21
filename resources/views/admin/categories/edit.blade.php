
@extends('layouts.admin')

@section('title', 'Edit Kategori')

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
        Edit Kategori
    </h1>

    <p class="text-muted-custom">
        Perbarui kategori {{ $category->name }}.
    </p>

</div>

<div class="admin-panel">

    <form action="{{ route('admin.categories.update', $category) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('admin.categories.form')

    </form>

</div>

@endsection

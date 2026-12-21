
@extends('layouts.admin')

@section('title', 'Edit Mobil')

@section('content')

<div class="mb-4">

    <a href="{{ route('admin.cars.index') }}"
       class="text-muted-custom">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Data Mobil

    </a>

    <div class="section-label mt-4 mb-2">
        MANAJEMEN ARMADA
    </div>

    <h1 class="page-title">
        Edit Mobil
    </h1>

    <p class="text-muted-custom">
        Perbarui informasi {{ $car->name }}.
    </p>

</div>

<div class="admin-panel">

    <form action="{{ route('admin.cars.update', $car) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.cars.form')

    </form>

</div>

@endsection

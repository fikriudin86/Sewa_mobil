
@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

    </div>

@endif

<div class="mb-4">

    <label for="name" class="form-label">
        Nama Kategori
    </label>

    <input type="text"
           name="name"
           id="name"
           class="form-control"
           value="{{ old('name', $category->name ?? '') }}"
           placeholder="Contoh: SUV, MPV, Sedan"
           maxlength="255"
           required>

    <small class="text-muted-custom d-block mt-2">
        Nama kategori tidak boleh sama dengan kategori lainnya.
    </small>

</div>

<hr class="my-4">

<div class="d-flex justify-content-end gap-2">

    <a href="{{ route('admin.categories.index') }}"
       class="btn btn-outline-secondary px-4">

        Batal

    </a>

    <button type="submit"
            class="btn btn-primary-custom">

        <i class="bi bi-check-lg me-2"></i>
        Simpan Kategori

    </button>

</div>

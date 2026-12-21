
@if($errors->any())

    <div class="alert alert-danger">

        <strong>Periksa kembali data berikut:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<div class="row g-4">

    <div class="col-md-6">

        <label class="form-label" for="name">
            Nama Mobil
        </label>

        <input type="text"
               name="name"
               id="name"
               class="form-control"
               value="{{ old('name', $car->name ?? '') }}"
               placeholder="Contoh: Toyota Avanza"
               required>

    </div>

    <div class="col-md-6">

        <label class="form-label" for="plate_number">
            Nomor Polisi
        </label>

        <input type="text"
               name="plate_number"
               id="plate_number"
               class="form-control text-uppercase"
               value="{{ old('plate_number', $car->plate_number ?? '') }}"
               placeholder="Contoh: D 1234 ABC"
               required>

    </div>

    <div class="col-md-6">

        <label class="form-label" for="category_id">
            Kategori Mobil
        </label>

        <select name="category_id"
                id="category_id"
                class="form-select"
                required>

            <option value="">Pilih kategori</option>

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    @selected(old('category_id', $car->category_id ?? '') == $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-6">

        <label class="form-label" for="transmission">
            Transmisi
        </label>

        <select name="transmission"
                id="transmission"
                class="form-select"
                required>

            <option value="manual"
                @selected(old('transmission', $car->transmission ?? '') === 'manual')>
                Manual
            </option>

            <option value="automatic"
                @selected(old('transmission', $car->transmission ?? '') === 'automatic')>
                Automatic
            </option>

        </select>

    </div>

    <div class="col-md-6">

        <label class="form-label" for="seats">
            Jumlah Kursi
        </label>

        <input type="number"
               name="seats"
               id="seats"
               class="form-control"
               min="1"
               max="255"
               value="{{ old('seats', $car->seats ?? 5) }}"
               required>

    </div>

    <div class="col-md-6">

        <label class="form-label" for="price_per_day">
            Harga Sewa per Hari
        </label>

        <div class="input-group">

            <span class="input-group-text">Rp</span>

            <input type="number"
                   name="price_per_day"
                   id="price_per_day"
                   class="form-control"
                   min="0.01"
                   max="9999999999.99"
                   step="0.01"
                   value="{{ old('price_per_day', $car->price_per_day ?? '') }}"
                   placeholder="350000"
                   required>

        </div>

    </div>

    <div class="col-md-6">

        <label class="form-label" for="status">
            Status Kendaraan
        </label>

        <select name="status"
                id="status"
                class="form-select"
                required>

            <option value="available"
                @selected(old('status', $car->status ?? 'available') === 'available')>
                Tersedia
            </option>

            <option value="rented"
                @selected(old('status', $car->status ?? '') === 'rented')>
                Disewa
            </option>

            <option value="maintenance"
                @selected(old('status', $car->status ?? '') === 'maintenance')>
                Perawatan
            </option>

        </select>

    </div>

    <div class="col-12">

        <label class="form-label" for="image">
            Foto Kendaraan
        </label>

        <div class="image-upload-box">

            <img id="imagePreview"
                 class="upload-preview mb-3"
                 @if(isset($car) && $car->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($car->image))
                     src="{{ asset('storage/' . $car->image) }}"
                 @else
                     style="display: none;"
                 @endif
                 alt="Preview foto mobil">

            <input type="file"
                   name="image"
                   id="image"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.webp"
                   onchange="previewImage(event)">

            <small class="text-muted-custom d-block mt-2">
                Format JPG, JPEG, PNG, WEBP.
                Maksimal 2 MB.
            </small>

        </div>

    </div>

</div>

<hr class="my-4">

<div class="d-flex justify-content-end gap-2">

    <a href="{{ route('admin.cars.index') }}"
       class="btn btn-outline-secondary px-4">

        Batal

    </a>

    <button type="submit"
            class="btn btn-primary-custom">

        <i class="bi bi-check-lg me-2"></i>
        Simpan Mobil

    </button>

</div>

@push('scripts')

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');

        if (!file) {
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(file);
    }
</script>

@endpush

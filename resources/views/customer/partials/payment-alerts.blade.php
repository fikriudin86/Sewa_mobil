@if(session('success'))

    <div class="alert alert-success mb-3" role="alert">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

    </div>

@endif

@if(session('error'))

    <div class="alert alert-danger mb-3" role="alert">

        <i class="bi bi-exclamation-circle me-2"></i>

        {{ session('error') }}

    </div>

@endif

@if($errors->any())

    <div class="alert alert-danger mb-3" role="alert">

        <strong>Terjadi kesalahan:</strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif
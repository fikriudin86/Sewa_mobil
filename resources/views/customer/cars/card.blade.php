
<article class="catalog-card">

    <div class="catalog-image-wrapper">

        @if($car->image_url)

            <img src="{{ $car->image_url }}"
                 alt="{{ $car->name }}"
                 class="catalog-image"
                 loading="lazy">

        @else

            <div class="catalog-image-placeholder">
                <i class="bi bi-car-front-fill"></i>
            </div>

        @endif

        <span class="catalog-availability">
            <i class="bi bi-check-circle-fill"></i>
            Tersedia
        </span>

    </div>

    <div class="catalog-card-body">

        <div class="catalog-category">

            {{ $car->category->name ?? 'Mobil' }}

        </div>

        <h3 class="catalog-car-name">

            {{ $car->name }}

        </h3>

        <div class="catalog-specifications">

            <span>

                <i class="bi bi-people"></i>

                {{ $car->seats }} Kursi

            </span>

            <span>

                <i class="bi bi-gear"></i>

                {{ $car->transmission === 'automatic' ? 'Matic' : 'Manual' }}

            </span>

        </div>

        <div class="catalog-price-section">

            <div class="catalog-price">

                Rp{{ number_format(
                    $car->price_per_day,
                    0,
                    ',',
                    '.'
                ) }}

            </div>

            <small>per hari</small>

        </div>


        <a href="{{ route('cars.show', array_merge(
                    ['car' => $car->id],
                    request()->only([
                        'start_date',
                        'end_date',
                        'pickup_location'
                    ])
                )) }}"
            class="catalog-button">


            Lihat Detail

            <i class="bi bi-arrow-right"></i>

        </a>

    </div>

</article>


<div class="booking-panel mt-4">

@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

    </div>

@endif

    <h2 class="booking-heading">
        Jadwal Penyewaan
    </h2>

    <p class="booking-description">
        Tentukan jadwal pengambilan dan pengembalian kendaraan.
    </p>

    <form id="availabilityForm"
          action="{{ route('cars.availability', $car) }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label for="bookingLocation"
                   class="booking-label">

                <i class="bi bi-geo-alt me-1"></i>
                Lokasi Pengambilan

            </label>

            <select name="pickup_location"
                    id="bookingLocation"
                    class="form-select"
                    required>

                <option value="Lajur Dago, Bandung">
                    Lajur Dago, Bandung
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label for="bookingStart"
                   class="booking-label">

                <i class="bi bi-calendar3 me-1"></i>
                Tanggal Pengambilan

            </label>

            <input type="datetime-local"
                   name="start_date"
                   id="bookingStart"
                   class="form-control"
                   min="{{ now()->format('Y-m-d\TH:i') }}"
                   value="{{ request('start_date') }}"
                   required>

        </div>

        <div class="mb-3">

            <label for="bookingEnd"
                   class="booking-label">

                <i class="bi bi-calendar-check me-1"></i>
                Tanggal Pengembalian

            </label>

            <input type="datetime-local"
                   name="end_date"
                   id="bookingEnd"
                   class="form-control"
                   value="{{ request('end_date') }}"
                   required>

        </div>

        <div id="bookingMessage"
             role="status"
             aria-live="polite"
             hidden>
        </div>

        <div class="booking-summary">

            <h3>Rincian Biaya Sewa</h3>

            <div class="booking-summary-row">

                <span>Harga per hari</span>

                <strong>
                    Rp{{ number_format(
                        $car->price_per_day,
                        0,
                        ',',
                        '.'
                    ) }}
                </strong>

            </div>

            <div class="booking-summary-row">

                <span>Durasi penyewaan</span>

                <strong id="bookingDuration">
                    -
                </strong>

            </div>

            <hr>

            <div class="booking-summary-row">

                <strong>Estimasi Total</strong>

                <strong id="bookingTotal"
                        class="booking-total">

                    Rp0

                </strong>

            </div>

        </div>

        <button type="submit"
                id="checkAvailabilityButton"
                class="catalog-button w-100 mt-3">

            <i class="bi bi-calendar-check"></i>

            Cek Ketersediaan Kendaraan

        </button>

        
@guest

    <a href="{{ route('bookings.confirm', $car) }}"
       data-url="{{ route('bookings.confirm', $car) }}"
       id="continueBookingButton"
       class="catalog-button w-100 mt-3"
       hidden>

        <i class="bi bi-arrow-right-circle"></i>
        Lanjutkan Pemesanan

    </a>

@else

    @if(auth()->user()->role === 'customer')

        <a href="{{ route('bookings.confirm', $car) }}"
           data-url="{{ route('bookings.confirm', $car) }}"
           id="continueBookingButton"
           class="catalog-button w-100 mt-3"
           hidden>

            <i class="bi bi-arrow-right-circle"></i>
            Lanjutkan Pemesanan

        </a>
@else

        <div class="alert alert-warning mt-3 mb-0">

            <i class="bi bi-info-circle me-2"></i>

            Anda sedang menggunakan akun administrator.
            Silakan login menggunakan akun pelanggan
            untuk melakukan pemesanan kendaraan.

        </div>

    @endif

@endguest

    </form>

</div>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('availabilityForm');

    if (!form) {
        return;
    }

    const startInput = document.getElementById('bookingStart');
    const endInput = document.getElementById('bookingEnd');

    const durationElement = document.getElementById('bookingDuration');
    const totalElement = document.getElementById('bookingTotal');

    const messageElement = document.getElementById('bookingMessage');
    const button = document.getElementById('checkAvailabilityButton');
    const continueButton =
        document.getElementById('continueBookingButton');

    let activeRequest = null;

    function formatRupiah(value) {

        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 2
        }).format(value);

    }

    function showMessage(message, success) {

        messageElement.hidden = false;

        messageElement.className = success
            ? 'booking-message booking-success'
            : 'booking-message booking-error';

        messageElement.textContent = message;

    }

    function resetResult() {
        if (continueButton) {
            continueButton.hidden = true;
            continueButton.removeAttribute('href');
        }

        if (activeRequest) {
            activeRequest.abort();
            activeRequest = null;
        }

        durationElement.textContent = '-';
        totalElement.textContent = 'Rp0';

        messageElement.hidden = true;

        button.disabled = false;

        button.innerHTML =
            '<i class="bi bi-calendar-check"></i> ' +
            'Cek Ketersediaan Kendaraan';

    }

    startInput.addEventListener('change', function () {

        endInput.min = startInput.value;

        resetResult();

    });

    endInput.addEventListener('change', resetResult);

    if (startInput.value) {
        endInput.min = startInput.value;
    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        resetResult();

        if (!startInput.value || !endInput.value) {

            showMessage(
                'Silakan lengkapi tanggal penyewaan.',
                false
            );

            return;

        }

        if (endInput.value <= startInput.value) {

            showMessage(
                'Tanggal pengembalian harus setelah pengambilan.',
                false
            );

            return;

        }

        const controller = new AbortController();

        activeRequest = controller;

        button.disabled = true;
        button.textContent = 'Memeriksa ketersediaan...';

        try {

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },

                body: new FormData(form),

                signal: controller.signal

            });

            const data = await response.json();

            if (activeRequest !== controller) {
                return;
            }

            if (!response.ok) {

                const errorMessage = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : data.message || 'Terjadi kesalahan.';

                showMessage(errorMessage, false);

                return;

            }

            durationElement.textContent =
                data.duration + ' hari';

            totalElement.textContent =
                formatRupiah(data.total_price);

            showMessage(
                data.message,
                data.available
            );

            if (continueButton && data.available) {

                const params = new URLSearchParams();

                params.set(
                    'pickup_location',
                    form.elements['pickup_location'].value
                );

                params.set(
                    'start_date',
                    startInput.value
                );

                params.set(
                    'end_date',
                    endInput.value
                );

                continueButton.href =
                    continueButton.dataset.url
                    + '?'
                    + params.toString();

                continueButton.hidden = false;

            }


        } catch (error) {

            if (error.name !== 'AbortError' &&
                activeRequest === controller) {

                showMessage(
                    'Gagal memeriksa kendaraan. Silakan coba kembali.',
                    false
                );

            }

        } finally {

            if (activeRequest === controller) {

                activeRequest = null;

                button.disabled = false;

                button.innerHTML =
                    '<i class="bi bi-calendar-check"></i> ' +
                    'Cek Ketersediaan Kendaraan';

            }

        }

    });

});

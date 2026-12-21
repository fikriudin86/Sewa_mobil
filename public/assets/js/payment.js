
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen HTML
    const paymentForm = document.getElementById(
        'paymentForm'
    );

    const paymentInput = document.getElementById(
        'payment_proof'
    );

    const paymentPreview = document.getElementById(
        'paymentPreview'
    );

    const previewImage = document.getElementById(
        'paymentPreviewImage'
    );

    const fileName = document.getElementById(
        'paymentFileName'
    );

    const fileSize = document.getElementById(
        'paymentFileSize'
    );

    const previewError = document.getElementById(
        'paymentPreviewError'
    );

    const changeButton = document.getElementById(
        'changePaymentProof'
    );

    const removeButton = document.getElementById(
        'removePaymentProof'
    );

    const submitButton = document.getElementById(
        'submitPaymentButton'
    );

    // Memastikan seluruh elemen tersedia
    if (
        !paymentForm ||
        !paymentInput ||
        !paymentPreview ||
        !previewImage ||
        !fileName ||
        !fileSize ||
        !previewError ||
        !changeButton ||
        !removeButton ||
        !submitButton
    ) {
        return;
    }

    // Konfigurasi upload
    const MAX_FILE_SIZE = 2 * 1024 * 1024;

    const allowedTypes = {
        jpg: 'image/jpeg',
        jpeg: 'image/jpeg',
        png: 'image/png',
        webp: 'image/webp'
    };

    const uploadsEnabled =
        paymentForm.dataset.uploadEnabled === 'true';

    let previewUrl = null;

    let imageReady = false;

    let isSubmitting = false;

    // Mengatur status tombol pengiriman
    function updateSubmitButton() {

        submitButton.disabled =
            !uploadsEnabled ||
            !imageReady ||
            !paymentInput.files[0] ||
            isSubmitting;

    }

    // Mengubah format ukuran file
    function formatFileSize(bytes) {

        if (bytes < 1024) {

            return bytes + ' B';

        }

        if (bytes < 1024 * 1024) {

            return (bytes / 1024).toFixed(2) + ' KB';

        }

        return (
            bytes / (1024 * 1024)
        ).toFixed(2) + ' MB';

    }

    // Mengosongkan preview
    function resetPreview() {

        imageReady = false;

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);

            previewUrl = null;

        }

        previewImage.removeAttribute('src');

        fileName.textContent = '';

        fileSize.textContent = '';

        paymentPreview.hidden = true;

        updateSubmitButton();

    }

    // Menghapus pesan kesalahan
    function clearError() {

        previewError.hidden = true;

        previewError.textContent = '';

        paymentInput.classList.remove('is-invalid');

        paymentInput.removeAttribute('aria-invalid');

    }

    // Menampilkan pesan kesalahan
    function showPreviewError(message) {

        paymentInput.value = '';

        resetPreview();

        paymentInput.classList.add('is-invalid');

        paymentInput.setAttribute(
            'aria-invalid',
            'true'
        );

        previewError.textContent = message;

        previewError.hidden = false;

    }

    // Validasi format dan ukuran file
    function validateFile(file) {

        const extension = file.name
            .split('.')
            .pop()
            .toLowerCase();

        if (!Object.hasOwn(allowedTypes, extension)) {

            return 'Format file tidak didukung. '
                + 'Gunakan JPG, JPEG, PNG, atau WEBP.';

        }

        if (file.type !== allowedTypes[extension]) {

            return 'Tipe file tidak sesuai dengan '
                + 'ekstensi gambar yang dipilih.';

        }

        if (file.size === 0) {

            return 'File kosong tidak diperbolehkan.';

        }

        if (file.size > MAX_FILE_SIZE) {

            return 'Ukuran file terlalu besar. '
                + 'Maksimal ukuran file adalah 2 MB.';

        }

        return null;

    }

    // Saat pelanggan memilih gambar
    paymentInput.addEventListener('change', function () {

        resetPreview();

        clearError();

        const file = paymentInput.files[0];

        if (!file) {

            return;

        }

        const validationError = validateFile(file);

        if (validationError) {

            showPreviewError(validationError);

            return;

        }

        previewUrl = URL.createObjectURL(file);

        fileName.textContent = file.name;

        fileSize.textContent = formatFileSize(file.size);

        previewImage.src = previewUrl;

        paymentPreview.hidden = false;

    });

    // Ketika gambar berhasil dimuat
    previewImage.addEventListener('load', function () {

        if (
            !previewUrl ||
            previewImage.src !== previewUrl
        ) {
            return;
        }

        imageReady = true;

        updateSubmitButton();

    });

    // Ketika gambar rusak
    previewImage.addEventListener('error', function () {

        if (!previewUrl) {

            return;

        }

        showPreviewError(
            'Gambar gagal ditampilkan atau rusak. '
            + 'Silakan pilih gambar lain.'
        );

    });

    // Menghapus gambar
    removeButton.addEventListener('click', function () {

        paymentInput.value = '';

        resetPreview();

        clearError();

        paymentInput.focus();

    });

    // Mengganti gambar
    changeButton.addEventListener('click', function () {

        paymentInput.click();

    });

    // Ketika formulir dikirim
    paymentForm.addEventListener('submit', function (event) {

        // Mencegah pengiriman ketika mode upload nonaktif
        if (!uploadsEnabled) {

            event.preventDefault();

            return;

        }

        // Mencegah pengiriman file yang belum siap
        if (!imageReady || !paymentInput.files[0]) {

            event.preventDefault();

            showPreviewError(
                'Silakan pilih bukti pembayaran yang valid.'
            );

            return;

        }

        // Mencegah pengiriman berulang
        if (isSubmitting) {

            event.preventDefault();

            return;

        }

        // Mengubah kondisi tombol saat pengiriman
        isSubmitting = true;

        updateSubmitButton();

        submitButton.textContent =
            'Sedang mengirim bukti pembayaran...';

    });

    // Kondisi awal tombol
    updateSubmitButton();

});

@extends('layouts.admin')

@section('title', 'Detail Pengembalian')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.returns.index') }}">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Pengembalian
    </a>
    <h1 class="page-title">Detail Pengembalian</h1>
    <p class="text-muted-custom">{{ $booking->booking_code }}</p>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @if(!$simulation)
        <div class="alert alert-warning">Modul hanya mendukung tindakan untuk pembayaran simulasi lokal terverifikasi. Data dapat dilihat, tetapi tidak dapat diproses.</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <section class="admin-panel mb-3">
                <h2 class="h5 mb-3"><i class="bi bi-car-front me-2"></i>Informasi penyewaan</h2>
                <dl class="return-details">
                    <dt>Pelanggan</dt><dd>{{ $booking->user->name }}</dd>
                    <dt>Kendaraan</dt><dd>{{ $booking->car->name }} ({{ $booking->car->plate_number }})</dd>
                    <dt>Pengambilan aktual</dt><dd>{{ $booking->picked_up_at?->format('d/m/Y H:i:s') ?? 'Belum tercatat' }}</dd>
                    <dt>Batas kembali</dt><dd>{{ $booking->end_date->format('d/m/Y H:i:s') }}</dd>
                    <dt>Catatan serah terima</dt><dd class="text-break">{{ $booking->handover_notes ?? '-' }}</dd>
                    <dt>Status pesanan</dt><dd>{{ $booking->status === 'completed' ? 'Selesai' : 'Sedang disewa' }}</dd>
                </dl>
            </section>

            @if($booking->status === 'ongoing' && !$booking->carReturn)
                <section class="admin-panel">
                    <h2 class="h5 mb-3">Pemeriksaan kendaraan</h2>
                    <form method="POST" action="{{ route('admin.returns.store', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <fieldset @disabled(!$simulation || !$booking->picked_up_at || $booking->car->status !== 'rented')>
                            <label for="condition" class="form-label">Kondisi kendaraan</label>
                            <select name="condition" id="condition" class="form-select mb-3" required>
                                <option value="">Pilih kondisi setelah pemeriksaan</option>
                                <option value="good" @selected(old('condition') === 'good')>Baik — tersedia kembali</option>
                                <option value="damaged" @selected(old('condition') === 'damaged')>Rusak — masuk pemeliharaan</option>
                            </select>
                            <label for="notes" class="form-label">Catatan hasil pemeriksaan</label>
                            <textarea name="notes" id="notes" class="form-control mb-2" rows="4" maxlength="1000"
                                      placeholder="Wajib untuk kendaraan rusak">{{ old('notes') }}</textarea>
                            <p class="small text-muted">Biaya kerusakan tidak dihitung otomatis. Waktu kembali dicatat dari server saat konfirmasi.</p>
                            <div class="form-check mb-3">
                                <input id="confirm_return" name="confirm_return" type="checkbox" value="1"
                                       class="form-check-input" required>
                                <label for="confirm_return" class="form-check-label">Saya telah menerima dan memeriksa kendaraan (simulasi).</label>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="bi bi-check-circle me-2"></i>Konfirmasi Pengembalian
                            </button>
                        </fieldset>
                    </form>
                </section>
            @elseif($booking->carReturn)
                @php
                    $returned = $booking->carReturn;
                @endphp
                <section class="admin-panel">
                    <h2 class="h5 mb-3">Hasil pengembalian</h2>
                    <dl class="return-details">
                        <dt>Waktu kembali aktual</dt><dd>{{ $returned->returned_at->format('d/m/Y H:i:s') }}</dd>
                        <dt>Kondisi saat kembali</dt><dd>{{ $returned->condition === 'good' ? 'Baik' : 'Rusak' }}</dd>
                        <dt>Catatan</dt><dd class="text-break">{{ $returned->notes ?? '-' }}</dd>
                        <dt>Petugas penerima</dt><dd>{{ $returned->receivedBy?->name ?? 'Belum tercatat' }}</dd>
                    </dl>
                </section>
            @else
                <div class="alert alert-warning">Pesanan selesai tetapi catatan pengembalian belum tersedia. Periksa data sebelumnya.</div>
            @endif
        </div>

        <div class="col-lg-5">
            <section class="admin-panel return-fee">
                <h2 class="h5 mb-3"><i class="bi bi-receipt me-2"></i>Denda keterlambatan</h2>
                @if($booking->carReturn)
                    @php
                        $returned = $booking->carReturn;
                    @endphp
                    <dl class="return-details">
                        <dt>Menit terlambat (dibulatkan ke atas)</dt><dd>{{ $returned->late_minutes ?? '-' }}</dd>
                        <dt>Jam dikenakan denda</dt><dd>{{ $returned->late_hours ?? '-' }}</dd>
                        <dt>Tarif per jam tercatat</dt><dd>{{ $returned->late_fee_per_hour === null ? '-' : 'Rp'.number_format($returned->late_fee_per_hour, 0, ',', '.') }}</dd>
                        <dt>Status denda</dt><dd>{{ $returned->late_fee_label }}</dd>
                    </dl>
                    <div class="return-total">Rp{{ number_format($returned->late_fee, 0, ',', '.') }}</div>
                    @if($returned->late_fee_status === 'pending' && $returned->late_fee > 0 && $simulation)
                        <hr>
                        <form method="POST" action="{{ route('admin.returns.settle', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="confirm_settlement" value="1" id="confirm_settlement" required>
                                <label class="form-check-label" for="confirm_settlement">Konfirmasi penyelesaian denda dalam simulasi, bukan penerimaan uang nyata.</label>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Tandai denda selesai (simulasi)</button>
                        </form>
                    @elseif($returned->late_fee_status === 'settled')
                        <p class="small mt-3 mb-0">Dicatat oleh {{ $returned->settledBy?->name ?? '-' }} pada {{ $returned->late_fee_settled_at?->format('d/m/Y H:i') ?? '-' }}.</p>
                    @endif
                @elseif($quote !== null)
                    <dl class="return-details">
                        <dt>Menit terlambat (dibulatkan ke atas)</dt><dd>{{ $quote['late_minutes'] }}</dd>
                        <dt>Jam dikenakan denda</dt><dd>{{ $quote['late_hours'] }}</dd>
                        <dt>Tarif per jam</dt><dd>Rp{{ number_format($quote['late_fee_per_hour'], 0, ',', '.') }}</dd>
                    </dl>
                    <div class="return-total">Rp{{ number_format($quote['late_fee'], 0, ',', '.') }}</div>
                    <p class="small mt-3 mb-0">Estimasi saat halaman dibuka. Denda akhir dihitung ulang otomatis saat konfirmasi, per jam keterlambatan yang dimulai.</p>
                    <a class="btn btn-sm btn-outline-secondary mt-3" href="{{ route('admin.returns.show', $booking) }}">Perbarui estimasi</a>
                @else
                    <p class="text-muted">Belum ada catatan denda.</p>
                @endif
            </section>
        </div>
    </div>
@endsection

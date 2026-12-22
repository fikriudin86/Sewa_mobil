@php
    $canHandover = $booking->status === 'paid'
        && !$booking->picked_up_at
        && $booking->start_date->lte(now())
        && $booking->end_date->isFuture()
        && $booking->car->status === 'available'
        && $booking->latestPayment?->status === 'verified'
        && $booking->latestPayment?->is_simulation
        && app()->environment('local')
        && config('payment.bank.enabled') === false;
@endphp

@if(in_array($booking->status, ['paid', 'ongoing', 'completed'], true))
    <section class="admin-panel mt-4 handover-detail">
        <h2 class="panel-title mb-3"><i class="bi bi-key me-2"></i>Serah Terima Kendaraan</h2>

        @if($booking->picked_up_at)
            <div class="alert alert-success">Kendaraan telah diserahkan.</div>
            <div class="booking-info-row"><span>Waktu pengambilan</span>
                <strong>{{ $booking->picked_up_at->format('d/m/Y H:i') }}</strong></div>
            <div class="booking-info-row"><span>Petugas</span>
                <strong>{{ $booking->handedOverBy?->name ?? '-' }}</strong></div>
            <div class="mt-3"><strong>Catatan kondisi</strong>
                <p class="handover-notes mb-0">{{ $booking->handover_notes ?? '-' }}</p></div>
        @elseif($booking->status === 'paid')
            <div class="alert alert-info">
                @if($booking->end_date->lte(now()))
                    Jadwal sewa telah berakhir. Hubungi pengelola untuk penyelesaian pesanan.
                @elseif($booking->start_date->isFuture())
                    Serah terima tersedia mulai {{ $booking->start_date->format('d/m/Y H:i') }}.
                @elseif($booking->car->status !== 'available')
                    Kendaraan belum tersedia. Periksa status mobil atau pengembalian sebelumnya.
                @elseif($canHandover)
                    Pesanan siap diproses. Pastikan identitas, kondisi dan penyerahan kendaraan sudah diperiksa.
                @else
                    Pembayaran belum memenuhi persyaratan serah terima simulasi.
                @endif
            </div>

            @if($canHandover)
                <button type="button" class="btn btn-handover w-100"
                        data-bs-toggle="modal" data-bs-target="#handoverModal">
                    <i class="bi bi-key me-2"></i>Konfirmasi Serah Terima
                </button>
            @endif
        @else
            <div class="alert alert-warning mb-0">Riwayat serah terima belum tercatat untuk pesanan lama ini.</div>
        @endif
    </section>
@endif

@if($canHandover)
    <div class="modal fade" id="handoverModal" tabindex="-1" aria-labelledby="handoverTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content handover-modal">
                <form method="POST" action="{{ route('admin.handovers.store', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title" id="handoverTitle">Konfirmasi Serah Terima</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="handover-summary mb-3">
                            <div><strong>{{ $booking->car->name }}</strong> · {{ $booking->car->plate_number }}</div>
                            <small>{{ $booking->booking_code }} · {{ $booking->user->name }}</small>
                        </div>
                        <div class="alert alert-warning small">Pengujian lokal saja. Jangan menyerahkan kendaraan sungguhan berdasarkan pembayaran simulasi.</div>
                        <label class="form-label" for="handover_notes">Catatan kondisi kendaraan</label>
                        <textarea id="handover_notes" name="handover_notes" class="form-control" rows="4"
                                  required minlength="5" maxlength="1000" placeholder="Contoh: Kondisi baik, bensin penuh, dokumen lengkap.">{{ old('handover_notes') }}</textarea>
                        <div class="form-check mt-3">
                            <input type="checkbox" class="form-check-input" id="confirm_handover" name="confirm_handover" value="1" required @checked(old('confirm_handover'))>
                            <label class="form-check-label" for="confirm_handover">Saya telah memeriksa identitas dan kondisi kendaraan dalam skenario simulasi.</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-handover">Ya, Catat Serah Terima</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

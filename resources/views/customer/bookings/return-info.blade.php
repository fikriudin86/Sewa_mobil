@if($booking->status === 'completed' && $booking->carReturn)
    @php
        $returnRecord = $booking->carReturn;
    @endphp
    <div class="alert alert-light border mt-3 mb-3">
        <h3 class="h6"><i class="bi bi-check-circle me-2 text-success"></i>Pengembalian kendaraan</h3>
        <div>Kembali: {{ $returnRecord->returned_at->format('d/m/Y H:i') }}</div>
        <div>Kondisi: {{ $returnRecord->condition === 'good' ? 'Baik' : 'Rusak' }}</div>
        @if($returnRecord->late_hours !== null)
            <div>Jam dikenakan denda: {{ $returnRecord->late_hours }}</div>
        @endif
        <div>Denda: <strong>Rp{{ number_format($returnRecord->late_fee, 0, ',', '.') }}</strong></div>
        <div>Status denda: {{ $returnRecord->late_fee_label }}</div>
        @if($returnRecord->notes)
            <div class="text-break">Catatan: {{ $returnRecord->notes }}</div>
        @endif
        <small class="text-muted">Penyelesaian denda pada sistem saat ini hanya simulasi.</small>
    </div>
@elseif($booking->status === 'ongoing')
    <div class="alert {{ $booking->end_date->lt(now()) ? 'alert-warning' : 'alert-light border' }} mt-3 mb-3">
        <strong><i class="bi bi-clock me-1"></i>{{ $booking->end_date->lt(now()) ? 'Melewati jadwal pengembalian' : 'Jadwal pengembalian' }}</strong>
        <div>{{ $booking->end_date->format('d/m/Y H:i') }}</div>
        <small>Denda simulasi Rp{{ number_format(config('rental.late_fee_per_hour'), 0, ',', '.') }} per jam keterlambatan yang dimulai. Denda akhir ditetapkan saat pengembalian.</small>
    </div>
@endif

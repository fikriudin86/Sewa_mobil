
@php

    $statuses = [
        'pending' => ['Menunggu Persetujuan', 'warning'],
        'approved' => ['Disetujui', 'success'],
        'rejected' => ['Ditolak', 'danger'],
        'waiting_payment' => ['Menunggu Verifikasi', 'warning'],
        'paid' => ['Sudah Dibayar', 'success'],
        'ongoing' => ['Sedang Disewa', 'primary'],
        'completed' => ['Selesai', 'success'],
        'cancelled' => ['Dibatalkan', 'secondary'],
    ];

    $statusInfo = $statuses[$status] ?? [
        $status,
        'secondary'
    ];

@endphp

<span class="booking-badge booking-badge-{{ $statusInfo[1] }}">

    <i class="bi bi-circle-fill me-1"></i>

    {{ $statusInfo[0] }}

</span>

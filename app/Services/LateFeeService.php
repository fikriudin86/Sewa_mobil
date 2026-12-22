<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class LateFeeService
{
    public function calculate(Booking $booking, CarbonInterface $returnedAt): array
    {
        $rate = config('rental.late_fee_per_hour');
        $limit = 9999999999; // Batas rupiah bulat untuk DECIMAL(12,2).

        if (!is_int($rate) || $rate < 0 || $rate > $limit) {
            throw ValidationException::withMessages([
                'return' => 'Konfigurasi tarif denda tidak valid.',
            ]);
        }

        $seconds = max(0, $returnedAt->getTimestamp()
            - $booking->end_date->getTimestamp());
        $minutes = intdiv($seconds + 59, 60);
        $hours = intdiv($seconds + 3599, 3600);

        if ($rate > 0 && $hours > intdiv($limit, $rate)) {
            throw ValidationException::withMessages([
                'return' => 'Nilai denda melebihi kapasitas penyimpanan. Hubungi pengelola sistem.',
            ]);
        }

        return [
            'late_minutes' => $minutes,
            'late_hours' => $hours,
            'late_fee_per_hour' => sprintf('%d.00', $rate),
            'late_fee' => sprintf('%d.00', $hours * $rate),
        ];
    }
}

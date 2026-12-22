<?php

namespace App\Services;

use App\Models\Car;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class CarAvailabilityService
{
    public const BLOCKING_STATUSES = [
        'pending',
        'approved',
        'waiting_payment',
        'paid',
        'ongoing',
    ];

    public function overlappingBookings(
        Builder $query,
        Carbon $start,
        Carbon $end
    ): Builder
    {
        return $query
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->where('start_date', '<', $end)
            ->where('end_date', '>', $start);
    }

    public function availableCars(
        Builder $query,
        Carbon $start,
        Carbon $end
    ): Builder
    {
        return $query
            ->where('status', 'available')
            ->whereDoesntHave(
                'bookings',
                function ($bookingQuery) use ($start, $end) {

                    $this->overlappingBookings(
                        $bookingQuery,
                        $start,
                        $end
                    );

                }
            );
    }

    public function isAvailable(
        Car $car,
        Carbon $start,
        Carbon $end
    ): bool
    {
        if ($end->lessThanOrEqualTo($start)) {
            return false;
        }

        return $this->availableCars(
            Car::query()->whereKey($car->id),
            $start,
            $end
        )->exists();
    }

    public function calculateDuration(
        Carbon $start,
        Carbon $end
    ): int
    {
        if ($end->lessThanOrEqualTo($start)) {
            throw new \InvalidArgumentException(
                'Tanggal pengembalian tidak valid.'
            );
        }

        $seconds = $end->getTimestamp()
            - $start->getTimestamp();

        return max(1, (int) ceil($seconds / 86400));
    }

    public function calculateTotal(
        Car $car,
        int $duration
    ): string
    {
        $priceInCents = (int) str_replace(
            '.',
            '',
            $car->price_per_day
        );

        // DECIMAL(12,2) hanya menampung 12 digit termasuk dua digit desimal.
        $limit = 999999999999;
        if ($duration < 1 || $duration > 4294967295
            || $priceInCents < 1 || $priceInCents > $limit
            || $duration > intdiv($limit, $priceInCents)) {
            throw ValidationException::withMessages([
                'end_date' => 'Total harga atau durasi melebihi batas penyimpanan. Perpendek jadwal sewa.',
            ]);
        }

        $totalInCents = $priceInCents * $duration;

        return sprintf(
            '%d.%02d',
            intdiv($totalInCents, 100),
            $totalInCents % 100
        );
    }
}
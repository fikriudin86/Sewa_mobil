<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LateFeeServiceTest extends TestCase
{
    public function test_fee_rounds_up_each_started_hour(): void
    {
        config(['rental.late_fee_per_hour' => 50000]);
        $booking = new Booking(['end_date' => '2026-12-25 12:00:00']);
        $end = Carbon::parse('2026-12-25 12:00:00', config('app.timezone'));

        foreach ([
            [-60, 0, 0, '0.00'],
            [0, 0, 0, '0.00'],
            [1, 1, 1, '50000.00'],
            [3600, 60, 1, '50000.00'],
            [3601, 61, 2, '100000.00'],
            [9000, 150, 3, '150000.00'],
        ] as [$seconds, $minutes, $hours, $amount]) {
            $result = (new LateFeeService())->calculate($booking, $end->copy()->addSeconds($seconds));
            $this->assertSame($minutes, $result['late_minutes']);
            $this->assertSame($hours, $result['late_hours']);
            $this->assertSame($amount, $result['late_fee']);
            $this->assertSame('50000.00', $result['late_fee_per_hour']);
        }
    }

    public function test_zero_rate_does_not_charge_a_fee(): void
    {
        config(['rental.late_fee_per_hour' => 0]);
        $booking = new Booking(['end_date' => '2026-12-25 12:00:00']);
        $result = (new LateFeeService())->calculate($booking, $booking->end_date->copy()->addHour());
        $this->assertSame(1, $result['late_hours']);
        $this->assertSame('0.00', $result['late_fee']);
    }

    public function test_invalid_negative_rate_is_rejected(): void
    {
        config(['rental.late_fee_per_hour' => -1]);
        $booking = new Booking(['end_date' => '2026-12-25 12:00:00']);
        $this->expectException(ValidationException::class);
        (new LateFeeService())->calculate($booking, $booking->end_date);
    }

    public function test_fee_above_database_limit_is_rejected(): void
    {
        config(['rental.late_fee_per_hour' => 9999999999]);
        $booking = new Booking(['end_date' => '2026-12-25 12:00:00']);
        $this->expectException(ValidationException::class);
        (new LateFeeService())->calculate($booking, $booking->end_date->copy()->addHours(2));
    }
}

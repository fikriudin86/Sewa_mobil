<?php

namespace Tests\Unit;

use App\Models\Car;
use App\Services\CarAvailabilityService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingPriceTest extends TestCase
{
    public function test_duration_and_price_are_rounded_correctly(): void
    {
        $service = new CarAvailabilityService();
        $start = Carbon::parse('2026-12-25 12:00:00');
        $this->assertSame(1, $service->calculateDuration($start, $start->copy()->addHour()));
        $this->assertSame(2, $service->calculateDuration($start, $start->copy()->addDay()->addSecond()));
        $car = new Car(['price_per_day' => '450000.25']);
        $this->assertSame('900000.50', $service->calculateTotal($car, 2));
    }

    public function test_price_cannot_exceed_database_limit(): void
    {
        $this->expectException(ValidationException::class);
        (new CarAvailabilityService())->calculateTotal(new Car(['price_per_day' => '9999999999.99']), 2);
    }
}

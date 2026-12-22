<?php

namespace Tests\Unit;

use App\Services\ReportService;
use PHPUnit\Framework\TestCase;

class ReportServiceTest extends TestCase
{
    public function test_csv_formula_inputs_are_prefixed(): void
    {
        $service = new ReportService();
        foreach (['=1+1', '+1', '-1', '@SUM(1)', '  =1', "\t=1", "\rhello"] as $value) {
            $this->assertSame("'" . $value, $service->csvCell($value));
        }
        $this->assertSame('450000.00', $service->csvCell('450000.00'));
        $this->assertSame('Toyota Avanza', $service->csvCell('Toyota Avanza'));
    }

    public function test_each_report_has_distinct_date_basis_and_columns(): void
    {
        $service = new ReportService();
        $this->assertSame('Tanggal pesanan dibuat', $service->basis('bookings'));
        $this->assertSame('Tanggal bukti pembayaran dikirim', $service->basis('payments'));
        $this->assertSame('Tanggal kendaraan dikembalikan', $service->basis('returns'));
        $this->assertSame('Tanggal kendaraan dikembalikan', $service->basis('fines'));
        $this->assertContains('Jenis transaksi', $service->columns('payments'));
        $this->assertContains('Status denda saat ini', $service->columns('fines'));
    }
}

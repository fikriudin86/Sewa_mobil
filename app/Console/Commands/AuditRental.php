<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AuditRental extends Command
{
    protected $signature = 'rental:audit';
    protected $description = 'Periksa konsistensi data rental tanpa perubahan database';

    public function handle(): int
    {
        $checks = [
            'Mobil rented tanpa booking ongoing' => Car::where('status', 'rented')
                ->whereDoesntHave('bookings', fn ($q) => $q->where('status', 'ongoing'))->count(),
            'Booking ongoing tanpa data serah terima' => Booking::where('status', 'ongoing')
                ->whereNull('picked_up_at')->count(),
            'Booking ongoing dengan mobil bukan rented' => Booking::where('status', 'ongoing')
                ->whereHas('car', fn ($q) => $q->where('status', '!=', 'rented'))->count(),
            'Mobil dengan lebih dari satu booking ongoing' => DB::query()->fromSub(
                Booking::query()->where('status', 'ongoing')->select('car_id')
                    ->groupBy('car_id')->havingRaw('COUNT(*) > 1'), 'duplicates')->count(),
            'Booking completed tanpa catatan kembali' => Booking::where('status', 'completed')
                ->whereDoesntHave('carReturn')->count(),
            'Booking belum completed tetapi memiliki pengembalian' => Booking::where('status', '!=', 'completed')
                ->whereHas('carReturn')->count(),
            'Booking waiting_payment tanpa pembayaran pending' => Booking::where('status', 'waiting_payment')
                ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'pending'))->count(),
            'Booking paid/ongoing/completed tanpa pembayaran verified' => Booking::whereIn('status', ['paid','ongoing','completed'])
                ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'verified'))->count(),
            'Booking dengan lebih dari satu pembayaran aktif' => DB::query()->fromSub(
                Payment::query()->whereIn('status', ['pending','verified'])->select('booking_id')
                    ->groupBy('booking_id')->havingRaw('COUNT(*) > 1'), 'duplicates')->count(),
            'Pembayaran verified dengan nominal tidak sesuai' => DB::table('payments as p')
                ->join('bookings as b', 'b.id', '=', 'p.booking_id')
                ->where('p.status', 'verified')->whereColumn('p.amount', '!=', 'b.total_price')->count(),
            'Denda positif tanpa status' => DB::table('car_returns')->where('late_fee', '>', 0)
                ->whereNull('late_fee_status')->count(),
            'Denda nonpositif masih pending/settled' => DB::table('car_returns')->where('late_fee', '<=', 0)
                ->whereIn('late_fee_status', ['pending','settled'])->count(),
        ];

        $rows = [];
        foreach ($checks as $label => $count) {
            $rows[] = [$label, $count, $count === 0 ? 'OK' : 'PERIKSA'];
        }

        $this->table(['Pemeriksaan', 'Jumlah', 'Hasil'], $rows);
        $this->info('Audit hanya membaca database. Temuan perlu diperiksa secara manual; tidak diperbaiki otomatis.');
        return array_sum($checks) === 0 ? self::SUCCESS : self::FAILURE;
    }
}

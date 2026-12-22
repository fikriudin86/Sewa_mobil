<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public const TYPES = [
        'bookings' => 'Pesanan',
        'payments' => 'Pembayaran',
        'returns' => 'Pengembalian',
        'fines' => 'Denda',
    ];

    public const BOOKING_STATUSES = [
        'pending' => 'Menunggu persetujuan',
        'approved' => 'Disetujui',
        'waiting_payment' => 'Menunggu verifikasi',
        'paid' => 'Terverifikasi',
        'ongoing' => 'Sedang disewa',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    public const PAYMENT_STATUSES = [
        'pending' => 'Menunggu verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ];

    public const FINE_STATUSES = [
        'not_required' => 'Tidak ada denda',
        'pending' => 'Belum diselesaikan',
        'settled' => 'Diselesaikan (simulasi)',
        'unknown' => 'Belum tercatat',
    ];

    public function basis(string $type): string
    {
        return match ($type) {
            'bookings' => 'Tanggal pesanan dibuat',
            'payments' => 'Tanggal bukti pembayaran dikirim',
            default => 'Tanggal kendaraan dikembalikan',
        };
    }

    public function query(string $type, CarbonImmutable $start, CarbonImmutable $end): Builder
    {
        if ($type === 'bookings') {
            $query = DB::table('bookings as b')
                ->join('users as u', 'u.id', '=', 'b.user_id')
                ->join('cars as c', 'c.id', '=', 'b.car_id')
                ->select('b.id', 'b.booking_code', 'u.name as customer', 'c.name as car',
                    'b.created_at as record_date', 'b.start_date', 'b.end_date',
                    'b.total_price', 'b.status');
            $date = 'b.created_at';
        } elseif ($type === 'payments') {
            $query = DB::table('payments as p')
                ->join('bookings as b', 'b.id', '=', 'p.booking_id')
                ->join('users as u', 'u.id', '=', 'b.user_id')
                ->join('cars as c', 'c.id', '=', 'b.car_id')
                ->select('p.id', 'b.booking_code', 'u.name as customer', 'c.name as car',
                    'p.created_at as record_date', 'p.amount', 'p.status',
                    'p.is_simulation', 'p.verified_at');
            $date = 'p.created_at';
        } else {
            $query = DB::table('car_returns as r')
                ->join('bookings as b', 'b.id', '=', 'r.booking_id')
                ->join('users as u', 'u.id', '=', 'b.user_id')
                ->join('cars as c', 'c.id', '=', 'b.car_id')
                ->select('r.id', 'b.booking_code', 'u.name as customer', 'c.name as car',
                    'r.returned_at as record_date', 'r.condition', 'r.late_hours',
                    'r.late_fee', 'r.late_fee_status', 'r.late_fee_settled_at');
            if ($type === 'fines') {
                $query->where('r.late_fee', '>', 0);
            }
            $date = 'r.returned_at';
        }

        return $query->where($date, '>=', $start)->where($date, '<', $end);
    }

    public function idColumn(string $type): string
    {
        return match ($type) {
            'bookings' => 'b.id',
            'payments' => 'p.id',
            default => 'r.id',
        };
    }

    public function columns(string $type): array
    {
        $base = ['ID', 'Kode pesanan', 'Pelanggan', 'Mobil', $this->basis($type)];

        return array_merge($base, match ($type) {
            'bookings' => ['Mulai sewa', 'Akhir sewa', 'Nilai pesanan (Rp)', 'Status saat ini'],
            'payments' => ['Nominal (Rp)', 'Status saat ini', 'Jenis transaksi', 'Waktu verifikasi'],
            default => ['Kondisi', 'Jam denda', 'Denda (Rp)', 'Status denda saat ini', 'Waktu penyelesaian'],
        });
    }

    public function row(string $type, object $record): array
    {
        $date = fn ($value) => $value ? CarbonImmutable::parse($value)->format('d/m/Y H:i') : '-';
        $base = [$record->id, $record->booking_code, $record->customer,
            $record->car, $date($record->record_date)];

        return array_merge($base, match ($type) {
            'bookings' => [$date($record->start_date), $date($record->end_date),
                $record->total_price, self::BOOKING_STATUSES[$record->status] ?? $record->status],
            'payments' => [$record->amount, self::PAYMENT_STATUSES[$record->status] ?? $record->status,
                $record->is_simulation ? 'Simulasi' : 'Non-simulasi', $date($record->verified_at)],
            default => [$record->condition === 'good' ? 'Baik' : 'Rusak',
                $record->late_hours ?? '-', $record->late_fee,
                self::FINE_STATUSES[$record->late_fee_status ?? 'unknown'] ?? 'Belum tercatat',
                $date($record->late_fee_settled_at)],
        });
    }

    public function summary(string $type, Builder $query): array
    {
        $count = (clone $query)->count();
        $cards = [['label' => 'Jumlah catatan', 'value' => $count, 'money' => false]];

        if ($type === 'bookings') {
            $cards[] = ['label' => 'Pesanan selesai', 'value' => (clone $query)->where('b.status', 'completed')->count(), 'money' => false];
            $cards[] = ['label' => 'Nilai pesanan selesai (bukan kas)', 'value' => (clone $query)->where('b.status', 'completed')->sum('b.total_price'), 'money' => true];
            $cards[] = ['label' => 'Pesanan dibatalkan', 'value' => (clone $query)->where('b.status', 'cancelled')->count(), 'money' => false];
        } elseif ($type === 'payments') {
            $verified = (clone $query)->where('p.status', 'verified')->whereNotNull('p.verified_at');
            $cards[] = ['label' => 'Terverifikasi simulasi', 'value' => (clone $verified)->where('p.is_simulation', true)->sum('p.amount'), 'money' => true];
            $cards[] = ['label' => 'Terverifikasi non-simulasi (bukan kas)', 'value' => (clone $verified)->where('p.is_simulation', false)->sum('p.amount'), 'money' => true];
            $cards[] = ['label' => 'Bukti menunggu verifikasi', 'value' => (clone $query)->where('p.status', 'pending')->count(), 'money' => false];
        } else {
            $cards[] = ['label' => 'Total denda tercatat', 'value' => (clone $query)->sum('r.late_fee'), 'money' => true];
            $cards[] = ['label' => 'Denda belum diselesaikan', 'value' => (clone $query)->where('r.late_fee_status', 'pending')->sum('r.late_fee'), 'money' => true];
            $cards[] = ['label' => 'Denda selesai (simulasi)', 'value' => (clone $query)->where('r.late_fee_status', 'settled')->sum('r.late_fee'), 'money' => true];
            $cards[] = ['label' => 'Denda status belum tercatat', 'value' => (clone $query)->whereNull('r.late_fee_status')->sum('r.late_fee'), 'money' => true];
        }
        return $cards;
    }

    // Lindungi CSV dari formula spreadsheet yang berasal dari input pengguna.
    public function csvCell(mixed $value): string
    {
        $value = (string) $value;
        if (preg_match('/^[\s\x00-\x1f]*[=+\-@]/u', $value)
            || preg_match('/^[\t\r\n]/', $value)) {
            return "'" . $value;
        }
        return $value;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\CarbonInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireBookings extends Command
{
    protected $signature = 'bookings:expire
                            {--dry-run : Periksa pesanan tanpa mengubah database}';

    protected $description =
        'Membatalkan pesanan yang telah melewati batas waktu';

    public function handle(): int
    {
        $now = now();

        $dryRun = (bool) $this->option('dry-run');

        $expiredCount = 0;
        $skippedCount = 0;

        $this->info('Memeriksa pesanan kedaluwarsa...');

        if ($dryRun) {
            $this->warn(
                'Mode simulasi: database tidak akan diubah.'
            );
        }

        Booking::query()

            ->where(function ($query) use ($now) {

                // Pesanan belum disetujui
                $query->where(function ($pending) use ($now) {

                    $pending->where('status', 'pending')
                        ->where('start_date', '<=', $now);

                })

                // Pesanan sudah disetujui
                ->orWhere(function ($approved) use ($now) {

                    $approved->where('status', 'approved')

                        ->where(function ($deadline) use ($now) {

                            $deadline->where(
                                'payment_deadline',
                                '<=',
                                $now
                            )

                            ->orWhere(
                                'start_date',
                                '<=',
                                $now
                            );

                        });

                });

            })

            ->select('id')

            ->chunkById(100, function ($bookings) use (
                $now,
                $dryRun,
                &$expiredCount,
                &$skippedCount
            ) {

                foreach ($bookings as $item) {

                    if ($dryRun) {

                        $booking = Booking::find($item->id);

                        if (!$booking) {
                            continue;
                        }

                        $reason = $this->expirationReason(
                            $booking,
                            $now
                        );

                        if (!$reason
                            || $this->hasActivePayment($booking)) {

                            $skippedCount++;

                            continue;
                        }

                        $expiredCount++;

                        $this->line(
                            $booking->booking_code
                            . ' - '
                            . $reason
                        );

                        continue;
                    }

                    // Membatalkan pesanan dalam transaksi
                    $result = DB::transaction(function () use (
                        $item,
                        $now
                    ) {

                        // Mengunci data agar tidak diproses
                        // bersamaan dengan pembayaran
                        $booking = Booking::query()
                            ->whereKey($item->id)
                            ->lockForUpdate()
                            ->first();

                        if (!$booking) {
                            return null;
                        }

                        // Memastikan ulang status dan deadline
                        $reason = $this->expirationReason(
                            $booking,
                            $now
                        );

                        if (!$reason) {
                            return null;
                        }

                        // Melindungi pembayaran aktif
                        if ($this->hasActivePayment($booking)) {
                            return null;
                        }

                        // Membatalkan pesanan
                        $booking->update([
                            'status' => 'cancelled',
                            'cancelled_at' => now(),
                            'cancellation_reason' => $reason,
                        ]);

                        return $booking->booking_code;

                    }, 3);

                    if ($result !== null) {

                        $expiredCount++;

                        $this->info(
                            'Pesanan dibatalkan: ' . $result
                        );

                    } else {

                        $skippedCount++;

                    }
                }
            });

        $this->newLine();

        $this->info(
            $dryRun
                ? 'Jumlah calon pesanan dibatalkan: '
                    . $expiredCount
                : 'Jumlah pesanan dibatalkan: '
                    . $expiredCount
        );

        $this->line(
            'Jumlah pesanan dilewati: ' . $skippedCount
        );

        return self::SUCCESS;
    }

    private function expirationReason(
        Booking $booking,
        CarbonInterface $now
    ): ?string
    {
        if ($booking->status === 'pending'
            && $booking->start_date->lte($now)) {

            return 'Dibatalkan otomatis karena jadwal '
                . 'pengambilan telah terlewati dan pesanan '
                . 'belum disetujui.';
        }

        if ($booking->status === 'approved') {

            if ($booking->start_date->lte($now)) {

                return 'Dibatalkan otomatis karena jadwal '
                    . 'pengambilan telah terlewati '
                    . 'tanpa penyelesaian pembayaran.';
            }

            if ($booking->payment_deadline
                && $booking->payment_deadline->lte($now)) {

                return 'Dibatalkan otomatis karena batas '
                    . 'waktu pembayaran telah terlewati.';
            }
        }

        return null;
    }

    private function hasActivePayment(
        Booking $booking
    ): bool
    {
        return $booking->payments()

            ->whereIn('status', [
                'pending',
                'verified',
            ])

            ->exists();
    }
}
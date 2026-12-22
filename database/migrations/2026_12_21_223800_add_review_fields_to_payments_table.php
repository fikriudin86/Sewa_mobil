<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('reviewed_at')
                ->nullable();

            $table->text('rejection_reason')
                ->nullable();

            $table->boolean('is_simulation')
                ->default(false);

        });

        // Menandai data pembayaran simulasi sebelumnya
        DB::table('payments')
            ->where(
                'notes',
                'SIMULASI: Bukti pembayaran untuk pengujian lokal.'
            )
            ->update([
                'is_simulation' => true,
            ]);
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {

            $table->dropForeign(['reviewed_by']);

            $table->dropColumn([
                'reviewed_by',
                'reviewed_at',
                'rejection_reason',
                'is_simulation',
            ]);

        });
    }
};
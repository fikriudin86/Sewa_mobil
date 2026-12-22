<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dateTime('picked_up_at')->nullable();
            $table->foreignId('handed_over_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->text('handover_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['handed_over_by']);
            $table->dropColumn(['picked_up_at', 'handed_over_by', 'handover_notes']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_returns', function (Blueprint $table) {
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('late_minutes')->nullable();
            $table->unsignedBigInteger('late_hours')->nullable();
            $table->decimal('late_fee_per_hour', 12, 2)->nullable();
            $table->string('late_fee_status', 20)->nullable()->index();
            $table->dateTime('late_fee_settled_at')->nullable();
            $table->foreignId('late_fee_settled_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('car_returns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('received_by');
            $table->dropConstrainedForeignId('late_fee_settled_by');
            $table->dropIndex(['late_fee_status']);
            $table->dropColumn(['late_minutes', 'late_hours', 'late_fee_per_hour',
                'late_fee_status', 'late_fee_settled_at']);
        });
    }
};

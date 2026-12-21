<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('car_id')
                ->constrained('cars')
                ->restrictOnDelete();

            $table->string('booking_code')->unique();

            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->string('pickup_location');
            $table->unsignedInteger('duration');

            $table->decimal('price_per_day', 12, 2);
            $table->decimal('total_price', 12, 2);

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'waiting_payment',
                'paid',
                'ongoing',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->dateTime('approved_at')->nullable();
            $table->dateTime('payment_deadline')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();

            $table->index([
                'car_id',
                'start_date',
                'end_date',
                'status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
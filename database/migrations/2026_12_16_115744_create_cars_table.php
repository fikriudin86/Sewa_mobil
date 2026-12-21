<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('plate_number')->unique();

            $table->enum('transmission', [
                'automatic',
                'manual'
            ]);

            $table->unsignedTinyInteger('seats');

            $table->decimal('price_per_day', 12, 2);

            $table->string('image')->nullable();

            $table->text('description')->nullable();

            $table->enum('status', [
                'available',
                'rented',
                'maintenance'
            ])->default('available');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
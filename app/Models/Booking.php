<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'car_id',
        'booking_code',
        'start_date',
        'end_date',
        'pickup_location',
        'duration',
        'price_per_day',
        'total_price',
        'status',
        'approved_at',
        'payment_deadline',
        'admin_notes',

        // Informasi pembatalan
        'cancelled_at',
        'cancellation_reason',
        'picked_up_at',
        'handed_over_by',
        'handover_notes',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'approved_at' => 'datetime',
        'payment_deadline' => 'datetime',
        'cancelled_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'duration' => 'integer',
        'price_per_day' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)
            ->latestOfMany();
    }

    public function handedOverBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handed_over_by');
    }

    public function carReturn(): HasOne
    {
        return $this->hasOne(CarReturn::class);
    }
}

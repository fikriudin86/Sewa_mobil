<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarReturn extends Model
{
    protected $fillable = [
        'booking_id',
        'returned_at',
        'late_fee',
        'condition',
        'notes',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
        'late_fee' => 'decimal:2',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
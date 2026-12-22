<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarReturn extends Model
{
    protected $fillable = [
        'booking_id', 'returned_at', 'late_fee', 'condition', 'notes',
        'received_by', 'late_minutes', 'late_hours', 'late_fee_per_hour',
        'late_fee_status', 'late_fee_settled_at', 'late_fee_settled_by',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
        'late_fee' => 'decimal:2',
        'late_fee_per_hour' => 'decimal:2',
        'late_minutes' => 'integer',
        'late_hours' => 'integer',
        'late_fee_settled_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function settledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'late_fee_settled_by');
    }

    public function getLateFeeLabelAttribute(): string
    {
        return match ($this->late_fee_status) {
            'not_required' => 'Tidak ada denda',
            'pending' => 'Belum diselesaikan',
            'settled' => 'Diselesaikan (simulasi)',
            default => 'Belum tercatat',
        };
    }
}

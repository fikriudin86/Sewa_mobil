<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'plate_number',
        'transmission',
        'seats',
        'price_per_day',
        'image',
        'status',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'seats' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            if (mb_strtolower($this->name) === 'toyota avanza') {
                return asset('assets/images/figma/2dad0a883db7b512644c92bf4802038f5d5edfec.jpg');
            }
            return null;
        }

        if (Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }

        $legacyPath = 'assets/images/cars/' .
            basename($this->image);

        if (is_file(public_path($legacyPath))) {
            return asset($legacyPath);
        }

        return null;
    }
}

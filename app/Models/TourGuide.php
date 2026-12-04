<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourGuide extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
        'location',
        'bio',
        'languages',
        'experience_years',
        'price_per_day',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price_per_day' => 'decimal:2',
            'experience_years' => 'integer',
            'is_available' => 'boolean',
        ];
    }
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'tour_guide_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'booking_date',
        'number_of_people',
        'notes',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'number_of_people' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }

    public function tourGuide(): BelongsTo
    {
        return $this->belongsTo(TourGuide::class);
    }
}

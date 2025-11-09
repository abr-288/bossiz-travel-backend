<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circuit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'destination',
        'country',
        'duration_days',
        'itinerary',
        'start_date',
        'end_date',
        'price_per_person',
        'currency',
        'images',
        'included_services',
        'max_participants',
        'available_spots',
        'difficulty_level',
        'external_id',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'itinerary' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'price_per_person' => 'decimal:2',
        'images' => 'array',
        'included_services' => 'array',
        'max_participants' => 'integer',
        'available_spots' => 'integer',
    ];

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cruise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'cruise_line',
        'ship_name',
        'departure_port',
        'arrival_port',
        'departure_date',
        'arrival_date',
        'duration_days',
        'itinerary',
        'price_per_person',
        'currency',
        'images',
        'amenities',
        'available_cabins',
        'external_id',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'arrival_date' => 'date',
        'duration_days' => 'integer',
        'itinerary' => 'array',
        'price_per_person' => 'decimal:2',
        'images' => 'array',
        'amenities' => 'array',
        'available_cabins' => 'integer',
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

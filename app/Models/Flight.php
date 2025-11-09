<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_number',
        'airline',
        'airline_logo',
        'departure_airport',
        'arrival_airport',
        'departure_city',
        'arrival_city',
        'departure_time',
        'arrival_time',
        'duration_minutes',
        'stops',
        'price',
        'currency',
        'cabin_class',
        'available_seats',
        'amenities',
        'external_id',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'duration_minutes' => 'integer',
        'stops' => 'integer',
        'price' => 'decimal:2',
        'available_seats' => 'integer',
        'amenities' => 'array',
    ];

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function getDurationFormatted()
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        return sprintf('%dh %02dm', $hours, $minutes);
    }
}

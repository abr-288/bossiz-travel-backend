<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'category',
        'year',
        'seats',
        'transmission',
        'fuel_type',
        'price_per_day',
        'currency',
        'pickup_location',
        'city',
        'country',
        'images',
        'features',
        'available',
        'external_id',
    ];

    protected $casts = [
        'year' => 'integer',
        'seats' => 'integer',
        'price_per_day' => 'decimal:2',
        'images' => 'array',
        'features' => 'array',
        'available' => 'boolean',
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'city',
        'country',
        'address',
        'latitude',
        'longitude',
        'stars',
        'rating',
        'review_count',
        'price_per_night',
        'currency',
        'images',
        'amenities',
        'external_id',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'stars' => 'integer',
        'rating' => 'decimal:2',
        'review_count' => 'integer',
        'price_per_night' => 'decimal:2',
        'images' => 'array',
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

    public function getAverageRating()
    {
        return $this->reviews()->avg('rating') ?? $this->rating;
    }
}

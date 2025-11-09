<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RapidApiService
{
    private $apiKey;
    private $flightHost;
    private $hotelHost;
    private $carHost;

    public function __construct()
    {
        $this->apiKey = config('services.rapidapi.key');
        $this->flightHost = config('services.rapidapi.flight_host');
        $this->hotelHost = config('services.rapidapi.hotel_host');
        $this->carHost = config('services.rapidapi.car_host');
    }

    /**
     * Search for flights
     */
    public function searchFlights(array $params)
    {
        try {
            $response = Http::withHeaders([
                'X-RapidAPI-Key' => $this->apiKey,
                'X-RapidAPI-Host' => $this->flightHost,
            ])->get("https://{$this->flightHost}/flights/search", [
                'origin' => $params['origin'],
                'destination' => $params['destination'],
                'departureDate' => $params['departure_date'],
                'returnDate' => $params['return_date'] ?? null,
                'adults' => $params['adults'] ?? 1,
                'children' => $params['children'] ?? 0,
                'cabinClass' => $params['cabin_class'] ?? 'economy',
                'currency' => $params['currency'] ?? 'XOF',
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $this->transformFlightData($response->json()),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch flights',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('RapidAPI Flight Search Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while searching flights',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Search for hotels
     */
    public function searchHotels(array $params)
    {
        try {
            $response = Http::withHeaders([
                'X-RapidAPI-Key' => $this->apiKey,
                'X-RapidAPI-Host' => $this->hotelHost,
            ])->get("https://{$this->hotelHost}/hotels/search", [
                'city' => $params['city'],
                'checkInDate' => $params['check_in_date'],
                'checkOutDate' => $params['check_out_date'],
                'adults' => $params['adults'] ?? 1,
                'children' => $params['children'] ?? 0,
                'rooms' => $params['rooms'] ?? 1,
                'currency' => $params['currency'] ?? 'XOF',
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $this->transformHotelData($response->json()),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch hotels',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('RapidAPI Hotel Search Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while searching hotels',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Search for car rentals
     */
    public function searchCars(array $params)
    {
        try {
            $response = Http::withHeaders([
                'X-RapidAPI-Key' => $this->apiKey,
                'X-RapidAPI-Host' => $this->carHost,
            ])->get("https://{$this->carHost}/cars/search", [
                'pickupLocation' => $params['pickup_location'],
                'pickupDate' => $params['pickup_date'],
                'dropoffDate' => $params['dropoff_date'],
                'currency' => $params['currency'] ?? 'XOF',
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $this->transformCarData($response->json()),
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to fetch cars',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('RapidAPI Car Search Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while searching cars',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Transform flight data from API response
     */
    private function transformFlightData($data)
    {
        if (!isset($data['data']) || !is_array($data['data'])) {
            return [];
        }

        return array_map(function ($flight) {
            return [
                'flight_number' => $flight['flightNumber'] ?? '',
                'airline' => $flight['airline']['name'] ?? '',
                'airline_logo' => $flight['airline']['logo'] ?? '',
                'departure_airport' => $flight['departure']['airport'] ?? '',
                'arrival_airport' => $flight['arrival']['airport'] ?? '',
                'departure_city' => $flight['departure']['city'] ?? '',
                'arrival_city' => $flight['arrival']['city'] ?? '',
                'departure_time' => $flight['departure']['time'] ?? '',
                'arrival_time' => $flight['arrival']['time'] ?? '',
                'duration_minutes' => $flight['duration'] ?? 0,
                'stops' => $flight['stops'] ?? 0,
                'price' => $flight['price']['amount'] ?? 0,
                'currency' => $flight['price']['currency'] ?? 'XOF',
                'cabin_class' => $flight['cabinClass'] ?? 'economy',
                'available_seats' => $flight['availableSeats'] ?? null,
                'amenities' => $flight['amenities'] ?? [],
                'external_id' => $flight['id'] ?? null,
            ];
        }, $data['data']);
    }

    /**
     * Transform hotel data from API response
     */
    private function transformHotelData($data)
    {
        if (!isset($data['data']) || !is_array($data['data'])) {
            return [];
        }

        return array_map(function ($hotel) {
            return [
                'name' => $hotel['name'] ?? '',
                'description' => $hotel['description'] ?? '',
                'city' => $hotel['city'] ?? '',
                'country' => $hotel['country'] ?? '',
                'address' => $hotel['address'] ?? '',
                'latitude' => $hotel['latitude'] ?? null,
                'longitude' => $hotel['longitude'] ?? null,
                'stars' => $hotel['stars'] ?? 0,
                'rating' => $hotel['rating'] ?? 0,
                'review_count' => $hotel['reviewCount'] ?? 0,
                'price_per_night' => $hotel['price']['amount'] ?? 0,
                'currency' => $hotel['price']['currency'] ?? 'XOF',
                'images' => $hotel['images'] ?? [],
                'amenities' => $hotel['amenities'] ?? [],
                'external_id' => $hotel['id'] ?? null,
            ];
        }, $data['data']);
    }

    /**
     * Transform car data from API response
     */
    private function transformCarData($data)
    {
        if (!isset($data['data']) || !is_array($data['data'])) {
            return [];
        }

        return array_map(function ($car) {
            return [
                'brand' => $car['brand'] ?? '',
                'model' => $car['model'] ?? '',
                'category' => $car['category'] ?? '',
                'year' => $car['year'] ?? date('Y'),
                'seats' => $car['seats'] ?? 5,
                'transmission' => $car['transmission'] ?? 'automatic',
                'fuel_type' => $car['fuelType'] ?? 'petrol',
                'price_per_day' => $car['price']['amount'] ?? 0,
                'currency' => $car['price']['currency'] ?? 'XOF',
                'pickup_location' => $car['pickupLocation'] ?? '',
                'city' => $car['city'] ?? '',
                'country' => $car['country'] ?? '',
                'images' => $car['images'] ?? [],
                'features' => $car['features'] ?? [],
                'available' => $car['available'] ?? true,
                'external_id' => $car['id'] ?? null,
            ];
        }, $data['data']);
    }
}

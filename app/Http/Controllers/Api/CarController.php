<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Services\RapidApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CarController extends Controller
{
    private $rapidApiService;

    public function __construct(RapidApiService $rapidApiService)
    {
        $this->rapidApiService = $rapidApiService;
    }

    /**
     * Search cars
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pickup_location' => 'required|string',
            'pickup_date' => 'required|date',
            'dropoff_date' => 'required|date|after:pickup_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->rapidApiService->searchCars($request->all());

        if ($result['success']) {
            foreach ($result['data'] as $carData) {
                Car::updateOrCreate(
                    ['external_id' => $carData['external_id']],
                    $carData
                );
            }

            return response()->json([
                'success' => true,
                'cars' => $result['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Get car details
     */
    public function show($id)
    {
        $car = Car::find($id);

        if (!$car) {
            return response()->json([
                'success' => false,
                'message' => 'Car not found'
            ], 404);
        }

        $car->load('reviews.user');

        return response()->json([
            'success' => true,
            'car' => $car,
        ]);
    }

    /**
     * Get all cars (with filters)
     */
    public function index(Request $request)
    {
        $query = Car::query()->where('available', true);

        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        if ($request->has('min_seats')) {
            $query->where('seats', '>=', $request->min_seats);
        }

        if ($request->has('min_price')) {
            $query->where('price_per_day', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        $sortBy = $request->get('sort_by', 'price_per_day');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $cars = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'cars' => $cars,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Services\RapidApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FlightController extends Controller
{
    private $rapidApiService;

    public function __construct(RapidApiService $rapidApiService)
    {
        $this->rapidApiService = $rapidApiService;
    }

    /**
     * Search flights
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'origin' => 'required|string',
            'destination' => 'required|string',
            'departure_date' => 'required|date',
            'return_date' => 'nullable|date|after:departure_date',
            'adults' => 'nullable|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'cabin_class' => 'nullable|in:economy,premium_economy,business,first',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->rapidApiService->searchFlights($request->all());

        if ($result['success']) {
            foreach ($result['data'] as $flightData) {
                Flight::updateOrCreate(
                    ['external_id' => $flightData['external_id']],
                    $flightData
                );
            }

            return response()->json([
                'success' => true,
                'flights' => $result['data'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Get flight details
     */
    public function show($id)
    {
        $flight = Flight::find($id);

        if (!$flight) {
            return response()->json([
                'success' => false,
                'message' => 'Flight not found'
            ], 404);
        }

        $flight->load('reviews.user');

        return response()->json([
            'success' => true,
            'flight' => $flight,
        ]);
    }

    /**
     * Get all flights (with filters)
     */
    public function index(Request $request)
    {
        $query = Flight::query();

        if ($request->has('departure_city')) {
            $query->where('departure_city', 'like', '%' . $request->departure_city . '%');
        }

        if ($request->has('arrival_city')) {
            $query->where('arrival_city', 'like', '%' . $request->arrival_city . '%');
        }

        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('airline')) {
            $query->where('airline', 'like', '%' . $request->airline . '%');
        }

        if ($request->has('max_stops')) {
            $query->where('stops', '<=', $request->max_stops);
        }

        $sortBy = $request->get('sort_by', 'price');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $flights = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'flights' => $flights,
        ]);
    }
}

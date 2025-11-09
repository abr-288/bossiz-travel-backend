<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Hotel;
use App\Models\Car;
use App\Models\Cruise;
use App\Models\Circuit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bookable_type' => 'required|in:flight,hotel,car,cruise,circuit',
            'bookable_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'travel_date' => 'required|date',
            'passenger_details' => 'nullable|array',
            'special_requests' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $bookableType = $this->getBookableModel($request->bookable_type);
        $bookable = $bookableType::find($request->bookable_id);

        if (!$bookable) {
            return response()->json([
                'success' => false,
                'message' => ucfirst($request->bookable_type) . ' not found'
            ], 404);
        }

        $totalPrice = $this->calculateTotalPrice($bookable, $request->quantity, $request->bookable_type);

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'bookable_type' => $bookableType,
            'bookable_id' => $request->bookable_id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'currency' => $bookable->currency ?? 'FCFA',
            'passenger_details' => $request->passenger_details,
            'special_requests' => $request->special_requests,
            'booking_date' => now(),
            'travel_date' => $request->travel_date,
            'status' => 'pending',
        ]);

        $booking->load('bookable', 'user');

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'booking' => $booking,
        ], 201);
    }

    /**
     * Get user bookings
     */
    public function index(Request $request)
    {
        $query = Booking::where('user_id', auth()->id())
            ->with('bookable');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('bookable_type')) {
            $bookableType = $this->getBookableModel($request->bookable_type);
            $query->where('bookable_type', $bookableType);
        }

        $bookings = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'bookings' => $bookings,
        ]);
    }

    /**
     * Get booking details
     */
    public function show($id)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->with('bookable', 'payment')
            ->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'booking' => $booking,
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancel($id)
    {
        $booking = Booking::where('user_id', auth()->id())->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        if ($booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already cancelled'
            ], 400);
        }

        if ($booking->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel completed booking'
            ], 400);
        }

        $booking->cancel();

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
            'booking' => $booking,
        ]);
    }

    /**
     * Get bookable model class
     */
    private function getBookableModel($type)
    {
        $models = [
            'flight' => Flight::class,
            'hotel' => Hotel::class,
            'car' => Car::class,
            'cruise' => Cruise::class,
            'circuit' => Circuit::class,
        ];

        return $models[$type] ?? null;
    }

    /**
     * Calculate total price
     */
    private function calculateTotalPrice($bookable, $quantity, $type)
    {
        switch ($type) {
            case 'flight':
                return $bookable->price * $quantity;
            case 'hotel':
                return $bookable->price_per_night * $quantity;
            case 'car':
                return $bookable->price_per_day * $quantity;
            case 'cruise':
            case 'circuit':
                return $bookable->price_per_person * $quantity;
            default:
                return 0;
        }
    }
}

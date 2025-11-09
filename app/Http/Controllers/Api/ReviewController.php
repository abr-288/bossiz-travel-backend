<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Flight;
use App\Models\Hotel;
use App\Models\Car;
use App\Models\Cruise;
use App\Models\Circuit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * Create a review
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reviewable_type' => 'required|in:flight,hotel,car,cruise,circuit',
            'reviewable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $reviewableType = $this->getReviewableModel($request->reviewable_type);
        $reviewable = $reviewableType::find($request->reviewable_id);

        if (!$reviewable) {
            return response()->json([
                'success' => false,
                'message' => ucfirst($request->reviewable_type) . ' not found'
            ], 404);
        }

        $existingReview = Review::where('user_id', auth()->id())
            ->where('reviewable_type', $reviewableType)
            ->where('reviewable_id', $request->reviewable_id)
            ->first();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this item'
            ], 400);
        }

        $review = Review::create([
            'user_id' => auth()->id(),
            'reviewable_type' => $reviewableType,
            'reviewable_id' => $request->reviewable_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Review created successfully',
            'review' => $review,
        ], 201);
    }

    /**
     * Get reviews for an item
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reviewable_type' => 'required|in:flight,hotel,car,cruise,circuit',
            'reviewable_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $reviewableType = $this->getReviewableModel($request->reviewable_type);

        $reviews = Review::where('reviewable_type', $reviewableType)
            ->where('reviewable_id', $request->reviewable_id)
            ->where('is_approved', true)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Get reviewable model class
     */
    private function getReviewableModel($type)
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
}

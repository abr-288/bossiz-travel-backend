<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Circuit;
use Illuminate\Http\Request;

class CircuitController extends Controller
{
    /**
     * Get all circuits (with filters)
     */
    public function index(Request $request)
    {
        $query = Circuit::query();

        if ($request->has('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        if ($request->has('country')) {
            $query->where('country', 'like', '%' . $request->country . '%');
        }

        if ($request->has('min_duration')) {
            $query->where('duration_days', '>=', $request->min_duration);
        }

        if ($request->has('max_duration')) {
            $query->where('duration_days', '<=', $request->max_duration);
        }

        if ($request->has('min_price')) {
            $query->where('price_per_person', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price_per_person', '<=', $request->max_price);
        }

        if ($request->has('difficulty_level')) {
            $query->where('difficulty_level', $request->difficulty_level);
        }

        if ($request->has('start_date_from')) {
            $query->where('start_date', '>=', $request->start_date_from);
        }

        $sortBy = $request->get('sort_by', 'start_date');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $circuits = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'circuits' => $circuits,
        ]);
    }

    /**
     * Get circuit details
     */
    public function show($id)
    {
        $circuit = Circuit::find($id);

        if (!$circuit) {
            return response()->json([
                'success' => false,
                'message' => 'Circuit not found'
            ], 404);
        }

        $circuit->load('reviews.user');

        return response()->json([
            'success' => true,
            'circuit' => $circuit,
        ]);
    }
}

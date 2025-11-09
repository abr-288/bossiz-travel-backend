<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cruise;
use Illuminate\Http\Request;

class CruiseController extends Controller
{
    /**
     * Get all cruises (with filters)
     */
    public function index(Request $request)
    {
        $query = Cruise::query();

        if ($request->has('departure_port')) {
            $query->where('departure_port', 'like', '%' . $request->departure_port . '%');
        }

        if ($request->has('cruise_line')) {
            $query->where('cruise_line', 'like', '%' . $request->cruise_line . '%');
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

        if ($request->has('departure_date_from')) {
            $query->where('departure_date', '>=', $request->departure_date_from);
        }

        $sortBy = $request->get('sort_by', 'departure_date');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $cruises = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'cruises' => $cruises,
        ]);
    }

    /**
     * Get cruise details
     */
    public function show($id)
    {
        $cruise = Cruise::find($id);

        if (!$cruise) {
            return response()->json([
                'success' => false,
                'message' => 'Cruise not found'
            ], 404);
        }

        $cruise->load('reviews.user');

        return response()->json([
            'success' => true,
            'cruise' => $cruise,
        ]);
    }
}

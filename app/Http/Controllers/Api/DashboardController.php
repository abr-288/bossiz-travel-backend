<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get client dashboard data
     */
    public function clientDashboard()
    {
        $user = auth()->user();

        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'confirmed_bookings' => Booking::where('user_id', $user->id)->where('status', 'confirmed')->count(),
            'pending_bookings' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'total_spent' => Payment::where('user_id', $user->id)->where('status', 'completed')->sum('amount'),
            'loyalty_points' => $user->loyalty_points,
        ];

        $recentBookings = Booking::where('user_id', $user->id)
            ->with('bookable', 'payment')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentPayments = Payment::where('user_id', $user->id)
            ->with('booking.bookable')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $bookingsByType = Booking::where('user_id', $user->id)
            ->select('bookable_type', DB::raw('count(*) as count'))
            ->groupBy('bookable_type')
            ->get()
            ->mapWithKeys(function ($item) {
                $type = class_basename($item->bookable_type);
                return [strtolower($type) => $item->count];
            });

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'recent_bookings' => $recentBookings,
            'recent_payments' => $recentPayments,
            'bookings_by_type' => $bookingsByType,
        ]);
    }

    /**
     * Get admin dashboard data
     */
    public function adminDashboard()
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $stats = [
            'total_users' => User::count(),
            'total_clients' => User::where('role', 'client')->count(),
            'total_agents' => User::where('role', 'agent')->count(),
            'total_bookings' => Booking::count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'cancelled_bookings' => Booking::where('status', 'cancelled')->count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
        ];

        $revenueByMonth = Payment::where('status', 'completed')
            ->where('paid_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw('DATE_FORMAT(paid_at, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $bookingsByType = Booking::select('bookable_type', DB::raw('count(*) as count'))
            ->groupBy('bookable_type')
            ->get()
            ->mapWithKeys(function ($item) {
                $type = class_basename($item->bookable_type);
                return [strtolower($type) => $item->count];
            });

        $recentBookings = Booking::with('user', 'bookable', 'payment')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $topCustomers = User::where('role', 'client')
            ->withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'revenue_by_month' => $revenueByMonth,
            'bookings_by_type' => $bookingsByType,
            'recent_bookings' => $recentBookings,
            'top_customers' => $topCustomers,
        ]);
    }
}

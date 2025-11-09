<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\FlightController;
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\CruiseController;
use App\Http\Controllers\Api\CircuitController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ReviewController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/flights', [FlightController::class, 'index']);
Route::get('/flights/{id}', [FlightController::class, 'show']);
Route::post('/flights/search', [FlightController::class, 'search']);

Route::get('/hotels', [HotelController::class, 'index']);
Route::get('/hotels/{id}', [HotelController::class, 'show']);
Route::post('/hotels/search', [HotelController::class, 'search']);

Route::get('/cars', [CarController::class, 'index']);
Route::get('/cars/{id}', [CarController::class, 'show']);
Route::post('/cars/search', [CarController::class, 'search']);

Route::get('/cruises', [CruiseController::class, 'index']);
Route::get('/cruises/{id}', [CruiseController::class, 'show']);

Route::get('/circuits', [CircuitController::class, 'index']);
Route::get('/circuits/{id}', [CircuitController::class, 'show']);

Route::get('/reviews', [ReviewController::class, 'index']);

Route::post('/payments/cinetpay/notify', [PaymentController::class, 'handleNotification']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments/initialize', [PaymentController::class, 'initialize']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
    Route::get('/payments/status/{transactionId}', [PaymentController::class, 'checkStatus']);

    Route::post('/reviews', [ReviewController::class, 'store']);

    Route::get('/dashboard/client', [DashboardController::class, 'clientDashboard']);
    Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard']);
});

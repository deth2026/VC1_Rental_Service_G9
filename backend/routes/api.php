<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\DamageReportController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\LoyaltyPointController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Cities
    Route::apiResource('cities', CityController::class);
    
    // Categories
    Route::apiResource('categories', CategoryController::class);
    
    // Shops
    Route::apiResource('shops', ShopController::class);
    
    // Vehicles
    Route::apiResource('vehicles', VehicleController::class);
    
    // Bookings
    Route::apiResource('bookings', BookingController::class);
    
    // Coupons
    Route::apiResource('coupons', CouponController::class);
    Route::post('/coupons/check', [CouponController::class, 'check']);
    
    // Payments
    Route::apiResource('payments', PaymentController::class);
    
    // Feedback
    Route::apiResource('feedback', FeedbackController::class);
    
    // Damage Reports
    Route::apiResource('damage-reports', DamageReportController::class);
    
    // Histories
    Route::apiResource('histories', HistoryController::class);
    
    // Loyalty Points
    Route::apiResource('loyalty-points', LoyaltyPointController::class);
});

<?php

use App\Http\Controllers\APIs\Reservations\PricingController;
use App\Http\Controllers\APIs\Vehicles\ApiVehicleController;
use App\Http\Controllers\APIs\PlacesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\Api\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Token Management Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tokens', [ApiTokenController::class, 'index']);
    Route::post('/tokens', [ApiTokenController::class, 'store']);
    Route::delete('/tokens/{tokenId}', [ApiTokenController::class, 'destroy']);
    Route::delete('/tokens', [ApiTokenController::class, 'destroyAll']);
});

// User API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [UserController::class, 'profile']);
    Route::put('/profile', [UserController::class, 'updateProfile']);
    Route::get('/stats', [UserController::class, 'stats']);
});



Route::get('/geo/resolve', [PricingController::class, 'resolve']);
// Body ile (JSON) teklif hesaplama
Route::post('/quotes', [PricingController::class, 'quote']);
Route::post('/vehicle-type-categories', [ApiVehicleController::class, 'vehicleTypeCategories']);

// Places (Google) proxy routes
Route::post('/places/autocomplete', [PlacesController::class, 'autocomplete']);
Route::post('/places/details', [PlacesController::class, 'details']);

// Reservation API Routes
Route::post('/reservations', [App\Http\Controllers\Api\ReservationController::class, 'store']);
Route::get('/reservations/{id}', [App\Http\Controllers\Api\ReservationController::class, 'show']);

// Payment API Routes
Route::post('/payments/process', [App\Http\Controllers\Api\PaymentController::class, 'process']);

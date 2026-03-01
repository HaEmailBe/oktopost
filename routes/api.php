<?php

use Illuminate\Http\Request;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BookedSpotController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ParkingSpotController;
use App\Http\Controllers\API\ReservationController;

Route::post('/login',    [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::middleware('auth:api')->group(function () {
    Route::get('spots', [ParkingSpotController::class, 'index']);
    Route::put('reservations/{id}/complete', [ReservationController::class, 'complete']);
    Route::post('reservations', [ReservationController::class, 'store']);

    Route::get('booked-spots/load', [BookedSpotController::class, 'load']);
    Route::get('booked-spots/analytics', [BookedSpotController::class, 'analytics']);
});

<?php

use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\ReservationApiController;
use App\Http\Controllers\Api\RoomApiController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SoapController;

// Public: lets teammates check that the service is running.
Route::get('/ping', fn () => ['message' => 'Reservation API is alive']);
// SOAP web service (XML). The rest of this service is REST (JSON).
Route::get('/soap/reservations', [SoapController::class, 'wsdl']); // GET /api/soap/reservations?wsdl

// Everything else needs a valid token from Aseel's Admin Service.
Route::middleware('auth.token')->group(function () {

    Route::middleware('role:admin,waiter')->group(function () {
        Route::get('/availability', AvailabilityController::class);
        Route::get('/rooms', [RoomApiController::class, 'index']);
        Route::get('/reservations', [ReservationApiController::class, 'index']);
        Route::patch('/reservations/{reservation}/status', [ReservationApiController::class, 'updateStatus']);
        Route::get('/rooms/{room}', [RoomApiController::class, 'show']);
        Route::post('/soap/reservations', [SoapController::class, 'handle']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::post('/rooms', [RoomApiController::class, 'store']);
        Route::put('/rooms/{room}', [RoomApiController::class, 'update']);
        Route::get('/stats', StatsController::class);
        Route::delete('/rooms/{room}', [RoomApiController::class, 'destroy']);
    });

    Route::middleware('role:waiter')->group(function () {
        Route::post('/reservations', [ReservationApiController::class, 'store']);
    });
});
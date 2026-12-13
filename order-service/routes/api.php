<?php

use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\TableController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\SoapController;
use Illuminate\Support\Facades\Route;

// public: quick check that the service is running
Route::get('/ping', fn () => response()->json(['service' => 'order', 'status' => 'ok']));

// ---- SOAP web service (XML). The rest of this service is REST (JSON). ----
Route::get('/soap/orders', [SoapController::class, 'wsdl']);   // GET /api/soap/orders?wsdl
Route::middleware('verify.token:admin,waiter,chef,cashier')->post('/soap/orders', [SoapController::class, 'handle']);

// ---- Tables: Admin CRUD, Waiter read + update status ----
Route::middleware('verify.token:admin,waiter')->group(function () {
    Route::get('/tables', [TableController::class, 'index']);
    Route::get('/tables/{table}', [TableController::class, 'show']);
    Route::match(['put', 'patch'], '/tables/{table}', [TableController::class, 'update']);
});
Route::middleware('verify.token:admin')->group(function () {
    Route::post('/tables', [TableController::class, 'store']);
    Route::delete('/tables/{table}', [TableController::class, 'destroy']);
    Route::get('/stats', StatsController::class);
});

// ---- Menu (read from the Admin Service, used by the waiter page) ----
Route::middleware('verify.token:waiter,admin')->get('/menu', [MenuController::class, 'index']);

// ---- Orders ----
Route::middleware('verify.token:admin,waiter,chef,cashier')->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
});
Route::middleware('verify.token:waiter')->group(function () {
    Route::post('/orders', [OrderController::class, 'store']);
    Route::match(['put', 'patch'], '/orders/{order}', [OrderController::class, 'update']);
    Route::delete('/orders/{order}', [OrderController::class, 'destroy']);
    Route::post('/orders/{order}/items', [OrderController::class, 'addItem']);
    Route::match(['put', 'patch'], '/orders/{order}/items/{item}', [OrderController::class, 'updateItem']);
    Route::delete('/orders/{order}/items/{item}', [OrderController::class, 'removeItem']);
});
// waiter: Sent / Served / Cancelled     cashier (called by the Billing Service): Paid
Route::middleware('verify.token:waiter,cashier')->patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);

// ---- Kitchen tickets ----
Route::middleware('verify.token:chef,admin')->get('/tickets/stats', [TicketController::class, 'stats']);
Route::middleware('verify.token:chef,waiter,admin')->group(function () {
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);
});
Route::middleware('verify.token:chef')->patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus']);

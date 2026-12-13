<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StatsController;

Route::middleware('verify.token:cashier,admin')->group(function () {

    Route::apiResource('invoices', InvoiceController::class)
        ->only(['index', 'show']);

    Route::get('payments', [PaymentController::class, 'index']);

    Route::get('payments/{id}', [PaymentController::class, 'show']);

});

Route::middleware('verify.token:cashier')->group(function () {

    Route::apiResource('invoices', InvoiceController::class)
        ->only(['store', 'update', 'destroy']);

    Route::post('payments', [PaymentController::class, 'store']);

});

Route::middleware('verify.token:admin')->group(function () {

    Route::get('stats', [StatsController::class, 'index']);

});


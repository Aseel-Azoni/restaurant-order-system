<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;

Route::apiResource('invoices', InvoiceController::class);

Route::get('payments', [PaymentController::class, 'index']);

Route::get('payments/{id}', [PaymentController::class, 'show']);

Route::post('payments', [PaymentController::class, 'store']);

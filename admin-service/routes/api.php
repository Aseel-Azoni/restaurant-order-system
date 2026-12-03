<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuItemApiController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // كل الأدوار تقدر تقرأ المنيو
    Route::get('/menu-items', [MenuItemApiController::class, 'index']);
    Route::get('/menu-items/{menuItem}', [MenuItemApiController::class, 'show']);

    // الإحصائيات للأدمن فقط
    Route::get('/stats', [StatsController::class, 'index'])->middleware('role:admin');
});
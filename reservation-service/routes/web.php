<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocalController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\WaitingListController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebServiceDemoController;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin only
Route::middleware(['web.auth', 'role:admin'])->group(function () {
    Route::resource('rooms', RoomController::class)->except('show');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

// Admin and waiter: read reservations and the waiting list, change a reservation status
Route::middleware(['web.auth', 'role:admin,waiter'])->group(function () {
    Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
        ->name('reservations.status');
    Route::get('waiting-list', [WaitingListController::class, 'index'])->name('waiting-list.index');
    Route::get('web-services', [WebServiceDemoController::class, 'index'])->name('web-services');
});

// Waiter only
Route::middleware(['web.auth', 'role:waiter'])->group(function () {
    Route::resource('reservations', ReservationController::class)->except(['index', 'show', 'destroy']);
    Route::get('calendar', CalendarController::class)->name('calendar');
    Route::resource('waiting-list', WaitingListController::class)
        ->only(['create', 'store', 'destroy'])
        ->parameters(['waiting-list' => 'waitingList']);
});

Route::get('/lang/{locale}', [LocalController::class, 'switch'])->name('lang.switch');

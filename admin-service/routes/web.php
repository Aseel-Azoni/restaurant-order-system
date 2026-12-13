<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TableController;
use App\Http\Controllers\RoomController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'home' : 'login');
});

Auth::routes(['register' => false]);

// Language switcher (en / ar)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('lang.switch');

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('menu-items', MenuItemController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
    Route::resource('tables', TableController::class)->except('show');
    Route::resource('rooms', RoomController::class)->except('show');
    Route::get('web-services', [\App\Http\Controllers\WebServiceDemoController::class, 'index'])->name('web-services');
});
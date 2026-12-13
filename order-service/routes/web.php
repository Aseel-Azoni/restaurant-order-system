<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

// language switcher (en / ar)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ar'], true)) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('lang.switch');

Route::get('/login', [WebController::class, 'loginForm'])->name('login');
Route::post('/login', [WebController::class, 'login'])->name('login.post');
Route::post('/logout', [WebController::class, 'logout'])->name('logout');
Route::get('/relogin', [WebController::class, 'relogin'])->name('relogin');

Route::get('/', [WebController::class, 'home'])->name('home');

Route::middleware('web.auth:waiter')->get('/waiter', [WebController::class, 'waiter'])->name('waiter');
Route::middleware('web.auth:chef')->get('/chef', [WebController::class, 'chef'])->name('chef');

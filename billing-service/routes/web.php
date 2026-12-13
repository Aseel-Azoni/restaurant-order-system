
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CashierController;
use App\Http\Middleware\CashierWebAuth;

Route::redirect('/', '/login');

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware(CashierWebAuth::class)->group(function () {

    Route::get('/dashboard', [CashierController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/orders', [CashierController::class, 'orders'])
        ->name('orders');

    Route::get('/invoices', [CashierController::class, 'invoices'])
        ->name('invoices');

    Route::get('/invoices/create/{orderId}', [CashierController::class, 'createInvoice'])
        ->whereNumber('orderId')
        ->name('invoices.create');

    Route::get('/invoices/{id}', [CashierController::class, 'showInvoice'])
        ->whereNumber('id')
        ->name('invoices.show');

    Route::post('/invoices', [CashierController::class, 'storeInvoice'])
        ->name('invoices.store');

    Route::patch('/invoices/{id}/discount', [CashierController::class, 'updateDiscount'])
        ->whereNumber('id')
        ->name('invoices.discount');

    Route::delete('/invoices/{id}', [CashierController::class, 'voidInvoice'])
        ->whereNumber('id')
        ->name('invoices.void');

    Route::get('/payments', [CashierController::class, 'payments'])
        ->name('payments');

    Route::post('/payments', [CashierController::class, 'storePayment'])
        ->name('payments.store');

});

Route::get('/language/{locale}', function (string $locale) {

    if (!in_array($locale, ['en', 'ar'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();

})->name('language.switch');

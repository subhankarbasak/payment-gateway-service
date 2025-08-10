<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentAdminController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LanguageController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/manual-payment/{order_id}', [PaymentController::class, 'showManualPaymentForm'])->name('payment.manual.form');
Route::post('/manual-payment', [PaymentController::class, 'submitManualPayment'])->name('payment.manual.submit');
Route::get('/retry-payment/{payment}', [PaymentController::class, 'showRetryForm'])->name('payment.retry');
Route::post('/retry-payment/{payment}', [PaymentController::class, 'retryPayment'])->name('payment.retry');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/payments', [PaymentAdminController::class, 'index'])->name('admin.payments.index');
    Route::post('/payments/{payment}/verify', [PaymentAdminController::class, 'verify'])->name('admin.payments.verify');
})->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/language/switch', [LanguageController::class, 'switch'])->name('language.switch');
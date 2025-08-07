<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/initiate-payment', [PaymentController::class, 'initiatePayment']);
    Route::post('/callback/{gateway}', [PaymentController::class, 'handleCallback']);
    Route::post('/webhook/{gateway}', [WebhookController::class, 'handle']);
});

Route::post('/webhook/{gateway}', [WebhookController::class, 'handle'])->middleware('verify.gateway.signature:gateway');

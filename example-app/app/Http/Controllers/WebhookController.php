<?php

// app/Http/Controllers/WebhookController.php
namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function handle(Request $request, $gateway)
    {
        $this->paymentService->handleCallback($request, $gateway);
        return response()->json(['status' => 'received']);
    }
}
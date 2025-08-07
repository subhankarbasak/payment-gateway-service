<?php

// app/Services/PaymentGateways/ManualGateway.php
namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;

class ManualGateway implements PaymentGatewayInterface
{
    public function initiatePayment(array $data): array
    {
        return [
            'gateway' => 'manual',
            'order_id' => $data['order_id'],
            'redirect_url' => route('payment.manual.form', ['order_id' => $data['order_id']]),
        ];
    }

    public function handleCallback(Request $request): array
    {
        $validated = $request->validate([
            'order_id' => 'required|string|exists:payments,order_id',
            'transaction_id' => 'required|string',
            'transaction_date' => 'required|date',
            'screenshot' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $screenshotPath = $request->file('screenshot')->store('screenshots', 's3');

        return [
            'transaction_id' => $validated['transaction_id'],
            'status' => 'pending_verification',
            'order_id' => $validated['order_id'],
            'extra_data' => [
                'transaction_date' => $validated['transaction_date'],
                'screenshot_path' => $screenshotPath,
            ],
        ];
    }
}
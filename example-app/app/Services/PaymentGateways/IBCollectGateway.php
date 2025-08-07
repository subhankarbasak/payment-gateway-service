<?php

// app/Services/PaymentGateways/IBCollectGateway.php

namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IBCollectGateway implements PaymentGatewayInterface
{
    public function initiatePayment(array $data): array
    {
        // Placeholder: Replace with actual IB Collect API call
        $payload = [
            'merchant_id' => config('services.ib_collect.merchant_id'),
            'order_id' => $data['order_id'],
            'amount' => $data['amount'],
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'callback_url' => route('payment.callback', ['gateway' => 'ib_collect']),
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.ib_collect.api_key'),
        ])->post(config('services.ib_collect.gateway_url'), $payload);

        if ($response->successful()) {
            $responseData = $response->json();
            return [
                'gateway' => 'ib_collect',
                'order_id' => $data['order_id'],
                'redirect_url' => $responseData['payment_url'],
            ];
        }

        throw new \Exception('IB Collect payment initiation failed');
    }

    public function handleCallback(Request $request): array
    {
        // Placeholder: Replace with actual IB Collect verification logic
        $signature = $request->header('X-IBCollect-Signature');
        $payload = $request->getContent();
        $expectedSignature = hash_hmac('sha256', $payload, config('services.ib_collect.secret'));

        if (!hash_equals($signature, $expectedSignature)) {
            throw new \Exception('Invalid IB Collect signature');
        }

        return [
            'transaction_id' => $request->input('transaction_id'),
            'status' => $request->input('status') === 'SUCCESS' ? 'success' : 'failed',
            'order_id' => $request->input('order_id'),
        ];
    }
}
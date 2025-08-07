<?php

// app/Services/PaymentGateways/PhonePeGateway.php

namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PhonePeGateway implements PaymentGatewayInterface
{
    public function initiatePayment(array $data): array
    {
        $payload = [
            'merchantId' => config('services.phonepe.merchant_id'),
            'merchantTransactionId' => $data['order_id'],
            'amount' => $data['amount'] * 100, // In paise
            'callbackUrl' => route('payment.callback', ['gateway' => 'phonepe']),
            'redirectUrl' => route('payment.callback', ['gateway' => 'phonepe']),
            'mobileNumber' => $data['customer_mobile'] ?? null,
        ];

        $encodedPayload = base64_encode(json_encode($payload));
        $saltKey = config('services.phonepe.salt_key');
        $saltIndex = config('services.phonepe.salt_index');
        $xVerify = hash('sha256', $encodedPayload . '/pg/v1/pay' . $saltKey) . '###' . $saltIndex;

        $response = Http::withHeaders(['X-VERIFY' => $xVerify])
            ->post('https://api.phonepe.com/apis/hermes/pg/v1/pay', ['request' => $encodedPayload]);

        if ($response->successful()) {
            $responseData = $response->json();
            return [
                'gateway' => 'phonepe',
                'order_id' => $data['order_id'],
                'redirect_url' => $responseData['data']['instrumentResponse']['redirectInfo']['url'],
            ];
        }

        throw new \Exception('PhonePe payment initiation failed');
    }

    public function handleCallback(Request $request): array
    {
        $payload = base64_decode($request->input('response'));
        $xVerify = $request->header('X-VERIFY');
        $saltKey = config('services.phonepe.salt_key');
        $saltIndex = config('services.phonepe.salt_index');
        $expectedXVerify = hash('sha256', $payload . '/pg/v1/status' . $saltKey) . '###' . $saltIndex;

        if ($xVerify !== $expectedXVerify) {
            throw new \Exception('Invalid PhonePe signature');
        }

        $responseData = json_decode($payload, true);
        return [
            'transaction_id' => $responseData['data']['transactionId'],
            'status' => $responseData['code'] === 'PAYMENT_SUCCESS' ? 'success' : 'failed',
            'order_id' => $responseData['data']['merchantTransactionId'],
        ];
    }
}
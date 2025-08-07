<?php

// app/Services/PaymentGateways/RazorpayGateway.php
namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayGateway implements PaymentGatewayInterface
{
    protected $api;

    public function __construct()
    {
        $this->api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
    }

    public function initiatePayment(array $data): array
    {
        $order = $this->api->order->create([
            'receipt' => $data['order_id'],
            'amount' => $data['amount'] * 100,
            'currency' => 'INR',
            'payment_capture' => 1,
        ]);

        return [
            'gateway' => 'razorpay',
            'order_id' => $order->id,
            'form_data' => [
                'key' => config('services.razorpay.key'),
                'order_id' => $order->id,
                'amount' => $data['amount'],
                'name' => $data['customer_name'],
                'email' => $data['customer_email'],
            ],
            'redirect_url' => null,
        ];
    }

    public function handleCallback(Request $request): array
    {
        $attributes = $request->all();
        $this->api->utility->verifyPaymentSignature($attributes);

        return [
            'transaction_id' => $request->input('razorpay_payment_id'),
            'status' => 'success',
            'order_id' => $request->input('razorpay_order_id'),
        ];
    }
}
<?php

// app/Services/CurrencyService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public function convert($amount, $fromCurrency, $toCurrency)
    {
        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        $response = Http::get('https://api.exchangerate-api.com/v4/latest/' . $fromCurrency, [
            'apiKey' => env('CURRENCY_API_KEY'),
        ]);

        $rate = $response->json()['rates'][$toCurrency] ?? 1;
        return round($amount * $rate, 2);
    }

    public function isSupportedByGateway($currency, $gateway)
    {
        $supportedCurrencies = [
            'razorpay' => ['INR', 'USD', 'EUR'],
            'paytm' => ['INR'],
            'phonepe' => ['INR'],
            'ib_collect' => ['INR'],
            'manual' => ['INR', 'USD', 'EUR'],
        ];

        return in_array($currency, $supportedCurrencies[$gateway] ?? []);
    }
}
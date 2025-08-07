
<?php

// config/payment.php

return [
    'gateways' => [
        'ib_collect' => \App\Services\PaymentGateways\IBCollectGateway::class,
        'razorpay' => \App\Services\PaymentGateways\RazorpayGateway::class,
        'paytm' => \App\Services\PaymentGateways\PaytmGateway::class,
        'phonepe' => \App\Services\PaymentGateways\PhonePeGateway::class,
        'manual' => \App\Services\PaymentGateways\ManualGateway::class,
    ],
    'supported_currencies' => [
        'razorpay' => ['INR', 'USD', 'EUR'],
        'paytm' => ['INR'],
        'phonepe' => ['INR'],
        'ib_collect' => ['INR'],
        'manual' => ['INR', 'USD', 'EUR'],
    ],
    'default_currency' => 'INR',
];
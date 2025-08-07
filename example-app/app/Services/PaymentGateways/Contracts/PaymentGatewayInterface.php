<?php

// app/Services/PaymentGateways/Contracts/PaymentGatewayInterface.php
namespace App\Services\PaymentGateways\Contracts;

use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function initiatePayment(array $data): array;
    public function handleCallback(Request $request): array;
}
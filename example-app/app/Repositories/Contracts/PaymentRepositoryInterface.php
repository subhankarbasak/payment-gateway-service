<?php

// app/Repositories/Contracts/PaymentRepositoryInterface.php
namespace App\Repositories\Contracts;

use App\Models\Payment;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;
    public function findByOrderId(string $orderId): ?Payment;
    public function update(Payment $payment, array $data): Payment;
}
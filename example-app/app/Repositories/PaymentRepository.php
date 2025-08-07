<?php

// app/Repositories/PaymentRepository.php
namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function findByOrderId(string $orderId): ?Payment
    {
        return Payment::where('order_id', $orderId)->firstOrFail();
    }

    public function update(Payment $payment, array $data): Payment
    {
        $payment->update($data);
        return $payment;
    }
}
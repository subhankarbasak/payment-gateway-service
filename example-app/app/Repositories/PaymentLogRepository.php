<?php

// app/Repositories/PaymentLogRepository.php
namespace App\Repositories;

use App\Models\PaymentLog;
use App\Repositories\Contracts\PaymentLogRepositoryInterface;

class PaymentLogRepository implements PaymentLogRepositoryInterface
{
    public function createLog(int $paymentId, string $action, array $data = []): PaymentLog
    {
        return PaymentLog::create([
            'payment_id' => $paymentId,
            'action' => $action,
            'data' => $data,
        ]);
    }
}
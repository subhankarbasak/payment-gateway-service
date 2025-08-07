<?php

// app/Repositories/Contracts/PaymentLogRepositoryInterface.php
namespace App\Repositories\Contracts;

use App\Models\PaymentLog;

interface PaymentLogRepositoryInterface
{
    public function createLog(int $paymentId, string $action, array $data = []): PaymentLog;
}
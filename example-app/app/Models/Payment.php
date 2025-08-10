<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Events\PaymentStatusUpdated;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'application_id', 'amount', 'currency', 'gateway', 'status',
        'return_url', 'transaction_id', 'response_data',
        'manual_transaction_id', 'manual_transaction_date', 'manual_screenshot_path',
        'customer_phone', // Added for SMS notifications
    ];

    protected $casts = [
        'response_data' => 'array',
        'manual_transaction_id' => 'encrypted',
    ];

    protected $dispatchesEvents = [
        'updated' => PaymentStatusUpdated::class,
    ];
}

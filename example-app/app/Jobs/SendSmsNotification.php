<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Payment;
use Illuminate\Foundation\Bus\Dispatchable;
use Twilio\Rest\Client;

class SendSmsNotification implements ShouldQueue
{
    use Queueable, Dispatchable;

    protected $payment;
    protected $status;

    /**
     * Create a new job instance.
     */
    public function __construct(Payment $payment, string $status)
    {
        $this->payment = $payment;
        $this->status = $status;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
        $message = sprintf(
            'Payment %s for order %s: %s',
            $this->payment->order_id,
            $this->status,
            $this->payment->amount . ' ' . $this->payment->currency
        );

        $client->messages->create(
            $this->payment->customer_phone ?? env('ADMIN_PHONE_NUMBER', '+1234567890'),
            [
                'from' => env('TWILIO_PHONE_NUMBER'),
                'body' => $message,
            ]
        );
    }
}

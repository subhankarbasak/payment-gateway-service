<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Payment;
use App\Notifications\ManualPaymentSubmitted;

class NotifyAdminManualPayment implements ShouldQueue
{
    use Queueable;

    protected $payment;

    /**
     * Create a new job instance.
     */
    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        // Assuming an Admin model or email
        \Illuminate\Support\Facades\Notification::route('mail', 'admin@yourdomain.com')
            ->notify(new ManualPaymentSubmitted($this->payment));
    }
}

<?php

// app/Console/Commands/VerifyManualPayments.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VerifyManualPayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'app:verify-manual-payments';
    protected $signature = 'payments:verify-manual';

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';
    protected $description = 'Verify pending manual payments using UPI APIs';

    protected $paymentRepository;

    public function __construct(PaymentRepositoryInterface $paymentRepository)
    {
        parent::__construct();
        $this->paymentRepository = $paymentRepository;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Payment::where('status', 'pending_verification')->each(function ($payment) {
            try {
                // Example: Verify with PhonePe API (replace with actual API)
                $response = Http::post('https://api.phonepe.com/apis/hermes/pg/v1/status', [
                    'merchantId' => config('services.phonepe.merchant_id'),
                    'transactionId' => $payment->manual_transaction_id,
                ]);

                if ($response->successful() && $response->json()['code'] === 'PAYMENT_SUCCESS') {
                    $this->paymentRepository->update($payment, ['status' => 'success']);
                    $this->info('Payment verified: ' . $payment->order_id);
                } else {
                    // Flag for admin review or mark as failed after timeout
                    if ($payment->created_at->diffInHours(now()) > 48) {
                        $this->paymentRepository->update($payment, ['status' => 'failed']);
                        $this->info('Payment failed (timeout): ' . $payment->order_id);
                    }
                }
            } catch (\Exception $e) {
                Log::error('Manual payment verification failed: ' . $e->getMessage());
            }
        });

        $this->info('Manual payment verification completed.');
    }
}

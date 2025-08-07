<?php

// app/Services/PaymentService.php
namespace App\Services;

use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\PaymentLogRepositoryInterface;
use App\Repositories\Contracts\GatewayRepositoryInterface;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CurrencyService;
use App\Models\Payment;

class PaymentService
{
    protected $paymentRepository;
    protected $gatewayRepository;
    protected $paymentLogRepository;
    protected $currencyService;
    protected $gateways;

    public function __construct(
        PaymentRepositoryInterface $paymentRepository,
        GatewayRepositoryInterface $gatewayRepository,
        PaymentLogRepositoryInterface $paymentLogRepository,
        CurrencyService $currencyService
    ) {
        $this->paymentRepository = $paymentRepository;
        $this->gatewayRepository = $gatewayRepository;
        $this->paymentLogRepository = $paymentLogRepository;
        $this->currencyService = $currencyService;
        $this->gateways = [
            'ib_collect' => \App\Services\PaymentGateways\IBCollectGateway::class,
            'razorpay' => \App\Services\PaymentGateways\RazorpayGateway::class,
            'paytm' => \App\Services\PaymentGateways\PaytmGateway::class,
            'phonepe' => \App\Services\PaymentGateways\PhonePeGateway::class,
            'manual' => \App\Services\PaymentGateways\ManualGateway::class,
        ];
    }

    public function initiatePayment(array $data): array
    {
        $gatewayConfig = $this->gatewayRepository->findByName($data['gateway']);
        if (!$gatewayConfig->is_active) {
            throw new \Exception('Gateway is not active');
        }

        if (!$this->currencyService->isSupportedByGateway($data['currency'], $data['gateway'])) {
            throw new \Exception('Currency not supported by gateway');
        }

        $amount = $this->currencyService->convert($data['amount'], $data['currency'], 'INR');

        $payment = DB::transaction(function () use ($data, $amount) {
            $payment = $this->paymentRepository->create([
                'order_id' => $data['order_id'],
                'application_id' => $data['application_id'],
                'amount' => $amount,
                'currency' => $data['currency'],
                'gateway' => $data['gateway'],
                'return_url' => $data['return_url'],
                'status' => 'pending',
            ]);

            $this->paymentLogRepository->createLog($payment->id, 'initiated', $data);
            return $payment;
        });

        $gateway = app($this->gateways[$data['gateway']]);
        return $gateway->initiatePayment($data + ['payment_id' => $payment->id, 'amount' => $amount]);
    }

    public function retryPayment(Payment $payment, string $gateway): array
    {
        if ($payment->status !== 'failed') {
            throw new \Exception('Payment cannot be retried');
        }

        $payment->update(['status' => 'pending', 'gateway' => $gateway]);
        $this->paymentLogRepository->createLog($payment->id, 'retry_initiated', ['gateway' => $gateway]);

        $gatewayInstance = app($this->gateways[$gateway]);
        return $gatewayInstance->initiatePayment([
            'order_id' => $payment->order_id,
            'application_id' => $payment->application_id,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'return_url' => $payment->return_url,
            'customer_name' => 'Retry User',
            'customer_email' => 'retry@example.com',
        ]);
    }

    public function handleCallback(Request $request, string $gateway): array
    {
        $payment = $this->paymentRepository->findByOrderId($request->input('order_id'));
        $gatewayInstance = app($this->gateways[$payment->gateway]);

        $response = $gatewayInstance->handleCallback($request);

        DB::transaction(function () use ($payment, $response, $request) {
            $this->paymentRepository->update($payment, [
                'transaction_id' => $response['transaction_id'],
                'status' => $response['status'],
                'response_data' => $response,
                'manual_transaction_id' => $response['extra_data']['transaction_id'] ?? null,
                'manual_transaction_date' => $response['extra_data']['transaction_date'] ?? null,
                'manual_screenshot_path' => $response['extra_data']['screenshot_path'] ?? null,
            ]);

            $this->paymentLogRepository->createLog($payment->id, 'callback_processed', $response);
        });

        // app/Services/PaymentService.php (in handleCallback)
        if ($response['status'] === 'failed') {
            event(new \App\Events\PaymentFailed($payment));
        }

        return [
            'redirect_url' => $payment->return_url . '?status=' . $response['status'] . '&transaction_id=' . $response['transaction_id'],
        ];
    }
}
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
use App\Services\CircuitBreakerService;

class PaymentService
{
    protected $paymentRepository;
    protected $gatewayRepository;
    protected $paymentLogRepository;
    protected $currencyService;
    protected $circuitBreakerService;
    protected $gateways;

    public function __construct(
        PaymentRepositoryInterface $paymentRepository,
        GatewayRepositoryInterface $gatewayRepository,
        PaymentLogRepositoryInterface $paymentLogRepository,
        CurrencyService $currencyService,
        CircuitBreakerService $circuitBreakerService
    ) {
        $this->paymentRepository = $paymentRepository;
        $this->gatewayRepository = $gatewayRepository;
        $this->paymentLogRepository = $paymentLogRepository;
        $this->currencyService = $currencyService;
        $this->circuitBreakerService = $circuitBreakerService;
        $this->gateways = config('payment.gateways');
    }

    public function initiatePayment(array $data): array
    {
        $gateway = $data['gateway'];
        $gatewayConfig = $this->gatewayRepository->findByName($gateway);
        if (!$gatewayConfig->is_active) {
            throw new \Exception('Gateway is not active');
        }

        if (!$this->currencyService->isSupportedByGateway($data['currency'], $gateway)) {
            throw new \Exception('Currency not supported by gateway');
        }

        if (!$this->circuitBreakerService->canAttempt($gateway)) {
            // Fallback to manual gateway
            $gateway = 'manual';
            $data['gateway'] = 'manual';
            $this->paymentLogRepository->createLog(0, 'gateway_fallback', ['from' => $data['gateway'], 'to' => 'manual']);
        }

        $amount = $this->currencyService->convert($data['amount'], $data['currency'], 'INR');

        $payment = DB::transaction(function () use ($data, $amount, $gateway) {
            $payment = $this->paymentRepository->create([
                'order_id' => $data['order_id'],
                'application_id' => $data['application_id'],
                'amount' => $amount,
                'currency' => $data['currency'],
                'gateway' => $gateway,
                'return_url' => $data['return_url'],
                'status' => 'pending',
            ]);

            $this->paymentLogRepository->createLog($payment->id, 'initiated', $data);
            return $payment;
        });

        try {
            $gatewayInstance = app($this->gateways[$gateway]);
            $response = $gatewayInstance->initiatePayment($data + ['payment_id' => $payment->id, 'amount' => $amount]);
            $this->circuitBreakerService->recordSuccess($gateway);
            return $response;
        } catch (\Exception $e) {
            $this->circuitBreakerService->recordFailure($gateway);
            throw $e;
        }
    }

    public function retryPayment(Payment $payment, string $gateway): array
    {
        if ($payment->status !== 'failed') {
            throw new \Exception('Payment cannot be retried');
        }

        if (!$this->circuitBreakerService->canAttempt($gateway)) {
            $gateway = 'manual';
        }

        $payment->update(['status' => 'pending', 'gateway' => $gateway]);
        $this->paymentLogRepository->createLog($payment->id, 'retry_initiated', ['gateway' => $gateway]);

        try {
            $gatewayInstance = app($this->gateways[$gateway]);
            $response = $gatewayInstance->initiatePayment([
                'order_id' => $payment->order_id,
                'application_id' => $payment->application_id,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'return_url' => $payment->return_url,
                'customer_name' => 'Retry User',
                'customer_email' => 'retry@example.com',
            ]);
            $this->circuitBreakerService->recordSuccess($gateway);
            return $response;
        } catch (\Exception $e) {
            $this->circuitBreakerService->recordFailure($gateway);
            throw $e;
        }
    }

    public function handleCallback(Request $request, string $gateway): array
    {
        $payment = $this->paymentRepository->findByOrderId($request->input('order_id'));
        $gatewayInstance = app($this->gateways[$payment->gateway]);

        try {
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

            if ($response['status'] === 'success') {
                $this->circuitBreakerService->recordSuccess($gateway);
            } elseif ($response['status'] === 'failed') {
                $this->circuitBreakerService->recordFailure($gateway);
                event(new \App\Events\PaymentFailed($payment));
            }

            \App\Jobs\SendSmsNotification::dispatch($payment, $response['status']);
            return [
                'redirect_url' => $payment->return_url . '?status=' . $response['status'] . '&transaction_id=' . $response['transaction_id'],
            ];
        } catch (\Exception $e) {
            $this->circuitBreakerService->recordFailure($gateway);
            throw $e;
        }
    }
}
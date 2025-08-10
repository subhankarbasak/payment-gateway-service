<?php

// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function initiatePayment(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|string',
            'order_id' => 'required|string|unique:payments,order_id',
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|in:INR,USD,EUR',
            'return_url' => 'required|url',
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string|regex:/^\+[0-9]{10,15}$/', // Added
            'gateway' => 'required|in:ib_collect,razorpay,paytm,phonepe,manual',
        ]);

        try {
            $response = $this->paymentService->initiatePayment($validated);

            if ($response['redirect_url']) {
                return redirect($response['redirect_url']);
            }

            return view('payment.redirect', [
                'paymentData' => $response['form_data'] ?? [],
                'gatewayUrl' => $response['redirect_url'] ?? null,
                'gateway' => $response['gateway'],
            ]);
        } catch (\Exception $e) {
            Log::error('Payment initiation failed: ' . $e->getMessage());
            return redirect()->to($validated['return_url'] . '?status=failed');
        }
    }

    public function handleCallback(Request $request, $gateway)
    {
        try {
            $response = $this->paymentService->handleCallback($request, $gateway);
            return redirect($response['redirect_url']);
        } catch (\Exception $e) {
            Log::error('Callback processing failed: ' . $e->getMessage());
            return redirect()->route('payment.retry', ['payment' => $request->input('order_id')]);
        }
    }

    public function showManualPaymentForm($orderId)
    {
        return view('payment.manual', ['order_id' => $orderId]);
    }

    public function submitManualPayment(Request $request)
    {
        $request->validate([
            'g-recaptcha-response' => 'required|recaptcha',
        ]);

        $response = $this->paymentService->handleCallback($request, 'manual');
        return redirect($response['redirect_url']);
    }

    public function showRetryForm(Payment $payment)
    {
        if ($payment->status !== 'failed') {
            return redirect($payment->return_url . '?status=' . $payment->status);
        }
        return view('payment.retry', compact('payment'));
    }

    public function retryPayment(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'gateway' => 'required|in:ib_collect,razorpay,paytm,phonepe,manual',
        ]);

        try {
            $response = $this->paymentService->retryPayment($payment, $validated['gateway']);
            if ($response['redirect_url']) {
                return redirect($response['redirect_url']);
            }
            return view('payment.redirect', [
                'paymentData' => $response['form_data'] ?? [],
                'gatewayUrl' => $response['redirect_url'] ?? null,
                'gateway' => $response['gateway'],
            ]);
        } catch (\Exception $e) {
            Log::error('Retry failed: ' . $e->getMessage());
            return redirect()->to($payment->return_url . '?status=failed');
        }
    }
}
<?php

// app/Http/Controllers/Admin/PaymentAdminController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Http\Request;

class PaymentAdminController extends Controller
{
    protected $paymentRepository;

    public function __construct(PaymentRepositoryInterface $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function index()
    {
        $payments = Payment::latest()->paginate(20);
        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Request $request, Payment $payment)
    {
        $request->validate(['status' => 'required|in:success,failed']);
        $this->paymentRepository->update($payment, ['status' => $request->status]);
        return redirect()->route('admin.payments.index')->with('success', 'Payment updated');
    }
}
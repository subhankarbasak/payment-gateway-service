<?php

// app/Services/InvoiceService.php
namespace App\Services;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function generateInvoice(Payment $payment)
    {
        $pdf = Pdf::loadView('payment.invoice', compact('payment'));
        return $pdf->store('invoices/' . $payment->order_id . '.pdf', 's3');
    }
}
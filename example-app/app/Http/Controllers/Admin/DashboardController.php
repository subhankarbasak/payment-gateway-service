<?php

// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_payments' => Payment::count(),
            'success' => Payment::where('status', 'success')->count(),
            'failed' => Payment::where('status', 'failed')->count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'pending_verification' => Payment::where('status', 'pending_verification')->count(),
            'success_payments' => Payment::where('status', 'success')->sum('amount'),
            'failed_payments' => Payment::where('status', 'failed')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('amount'),
            'pending_verification_payments' => Payment::where('status', 'pending_verification')->sum('amount'),
            'total_amount' => Payment::sum('amount'),
            'total_success_amount' => Payment::where('status', 'success')->sum('amount'),
            'manual_payments' => Payment::where('gateway', 'manual')->count(),
            'manual_success' => Payment::where('gateway', 'manual')->where('status', 'success')->count(),
            'manual_failed' => Payment::where('gateway', 'manual')->where('status',
                'failed')->count(),
            'manual_pending' => Payment::where('gateway', 'manual')->where('status', 'pending')->count(),
            'manual_pending_verification' => Payment::where('gateway', 'manual')->where('status',
                'pending_verification')->count(),
        ];
        return view('admin.payments.dashboard', compact('stats'));
    }
}
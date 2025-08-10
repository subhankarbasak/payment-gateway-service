<!-- resources/views/payment/retry.blade.php -->
@extends('layouts.app')

@section('title', __('messages.retry_payment'))

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4">{{ __('messages.retry_payment') }}</h1>
    <p class="mb-4">{{ __('messages.select_method') }}</p>
    <form action="{{ route('payment.retry', $payment->id) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium">{{ __('messages.transaction_id') }}</label>
            <select name="gateway" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100" required>
                <option value="ib_collect">Indian Bank (IB Collect)</option>
                <option value="razorpay">Razorpay</option>
                <option value="paytm">Paytm</option>
                <option value="phonepe">PhonePe</option>
                <option value="manual">Manual (QR Code/Cash)</option>
            </select>
        </div>
        <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded">{{ __('messages.submit_payment') }}</button>
    </form>
</div>
@endsection
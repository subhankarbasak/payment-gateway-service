<!-- resources/views/admin/payments/verify.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Verify Payment')

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4">Verify Manual Payment</h1>
    <p class="mb-4">Order ID: {{ $payment->order_id }}</p>
    <p class="mb-4">Transaction ID: {{ $payment->manual_transaction_id }}</p>
    <p class="mb-4">Transaction Date: {{ $payment->manual_transaction_date }}</p>
    @if ($payment->manual_screenshot_path)
        <img src="{{ \Storage::url($payment->manual_screenshot_path) }}" alt="Screenshot" class="mb-4 max-w-full">
    @endif
    <form action="{{ route('admin.payments.verify', $payment) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100" required>
                <option value="success">Approve</option>
                <option value="failed">Reject</option>
            </select>
        </div>
        <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded">Submit</button>
    </form>
</div>
@endsection
<!-- resources/views/admin/payments/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Payments List')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Payments</h1>
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Gateway</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Currency</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($payments as $payment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->order_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->gateway ?? 'Manual' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->amount }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->currency }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->status }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($payment->status === 'pending_verification')
                                <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="inline">
                                    @csrf
                                    <select name="status" class="border rounded p-1">
                                        <option value="success">Approve</option>
                                        <option value="failed">Reject</option>
                                    </select>
                                    <button type="submit" class="bg-primary-500 text-white px-2 py-1 rounded">Verify</button>
                                </form>
                            @endif
                            @if ($payment->manual_screenshot_path)
                                <a href="{{ \Storage::url($payment->manual_screenshot_path) }}" target="_blank" class="text-primary-500">View Screenshot</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
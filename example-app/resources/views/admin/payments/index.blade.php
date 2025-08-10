<!-- resources/views/admin/payments/index.blade.php -->
@extends('admin.layouts.app')

@section('title', __('messages.payments_list'))

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">{{ __('messages.payments_list') }}</h1>
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">{{ __('messages.order_id') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">{{ __('messages.gateway') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">{{ __('messages.amount') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">{{ __('messages.currency') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">{{ __('messages.status') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($payments as $payment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->order_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->gateway ?? 'Manual' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->amount }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->currency }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ __("messages.{$payment->status}") }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($payment->status === 'pending_verification')
                                <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="inline">
                                    @csrf
                                    <select name="status" class="border rounded p-1">
                                        <option value="success">{{ __('messages.approve') }}</option>
                                        <option value="failed">{{ __('messages.reject') }}</option>
                                    </select>
                                    <button type="submit" class="bg-primary-500 text-white px-2 py-1 rounded">{{ __('messages.verify') }}</button>
                                </form>
                            @endif
                            @if ($payment->manual_screenshot_path)
                                <a href="{{ \Storage::url($payment->manual_screenshot_path) }}" target="_blank" class="text-primary-500">{{ __('messages.view_screenshot') }}</a>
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
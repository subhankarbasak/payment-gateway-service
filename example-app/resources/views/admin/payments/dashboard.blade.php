<!-- resources/views/admin/payments/dashboard.blade.php -->
@extends('admin.layouts.app')

@section('title', __('messages.dashboard'))

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-10 0h-3a1 1 0 01-1-1v-10a1 1 0 011-1h3z" />
        </svg>
        {{ __('messages.dashboard') }}
    </h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow transition-transform hover:scale-105">
            <h3 class="text-lg font-semibold">{{ __('messages.total_payments') }}</h3>
            <p class="text-2xl">{{ $stats['total_payments'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow transition-transform hover:scale-105">
            <h3 class="text-lg font-semibold">{{ __('messages.success_payments') }}</h3>
            <p class="text-2xl">{{ $stats['success_payments'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow transition-transform hover:scale-105">
            <h3 class="text-lg font-semibold">{{ __('messages.pending_verification') }}</h3>
            <p class="text-2xl">{{ $stats['manual_pending'] }}</p>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">{{ __('messages.payment_status_distribution') }}</h3>
        <canvas id="paymentChart" class="max-h-96"></canvas>
    </div>
    <script>
        const ctx = document.getElementById('paymentChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['{{ __('messages.pending') }}', '{{ __('messages.success') }}', '{{ __('messages.failed') }}', '{{ __('messages.pending_verification') }}'],
                datasets: [{
                    data: [{{ $stats['pending'] }}, {{ $stats['success'] }}, {{ $stats['failed'] }}, {{ $stats['pending_verification'] }}],
                    backgroundColor: ['#FFCE56', '#36A2EB', '#FF6384', '#4BC0C0'],
                    borderColor: ['#FFFFFF', '#FFFFFF', '#FFFFFF', '#FFFFFF'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: true, text: '{{ __('messages.payment_status_distribution') }}' }
                },
                animation: { duration: 1000, easing: 'easeInOutQuad' }
            }
        });
    </script>
</div>
@endsection
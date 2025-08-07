<!-- resources/views/admin/payments/dashboard.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Payments Dashboard')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Payments Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h3 class="text-lg font-semibold">Total Payments</h3>
            <p class="text-2xl">{{ $stats['total_payments'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h3 class="text-lg font-semibold">Successful Payments</h3>
            <p class="text-2xl">{{ $stats['success_payments'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h3 class="text-lg font-semibold">Pending Verification</h3>
            <p class="text-2xl">{{ $stats['manual_pending'] }}</p>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Payment Status Distribution</h3>
        <canvas id="paymentChart"></canvas>
    </div>
    <script>
        const ctx = document.getElementById('paymentChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Pending', 'Success', 'Failed', 'Pending Verification'],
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
                    title: { display: true, text: 'Payment Status Distribution' }
                }
            }
        });
    </script>
</div>
@endsection
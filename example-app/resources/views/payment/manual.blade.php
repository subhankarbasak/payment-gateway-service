<!-- resources/views/payment/manual.blade.php -->
@extends('layouts.app')

@section('title', 'Manual Payment')

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md" x-data>
    <h1 class="text-2xl font-bold mb-4">Manual Payment</h1>
    <p class="mb-4">Scan the QR code below to make a payment via UPI:</p>
    <img src="{{ asset('images/static-qr-code.png') }}" alt="Static QR Code" class="mb-4 mx-auto">
    <form action="{{ route('payment.manual.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order_id }}">
        <div class="mb-4">
            <label class="block text-sm font-medium">Transaction ID</label>
            <input type="text" name="transaction_id" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Transaction Date</label>
            <input type="datetime-local" name="transaction_date" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Upload Payment Screenshot</label>
            <input type="file" name="screenshot" accept="image/*,application/pdf" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100" required @change="previewImage($event)">
            <img id="screenshot-preview" class="mt-2 hidden max-w-xs mx-auto" />
        </div>
        <div class="mb-4">
            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
        </div>
        <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded">Submit Payment</button>
    </form>
    <script>
        function previewImage(event) {
            const preview = document.getElementById('screenshot-preview');
            preview.src = URL.createObjectURL(event.target.files[0]);
            preview.classList.remove('hidden');
        }
    </script>
    <script src="https://www.google.com/recaptcha/api.js"></script>
</div>
@endsection
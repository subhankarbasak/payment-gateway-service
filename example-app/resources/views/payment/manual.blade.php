<!-- resources/views/payment/manual.blade.php -->
@extends('layouts.app')

@section('title', __('messages.manual_payment'))

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md transition-all duration-300 ease-in-out" x-data="{ loading: false }">
    <h1 class="text-2xl font-bold mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        {{ __('messages.manual_payment') }}
    </h1>
    <p class="mb-4">{{ __('messages.scan_qr') }}</p>
    <img src="{{ asset('images/static-qr-code.png') }}" alt="Static QR Code" class="mb-4 mx-auto rounded shadow">
    <form action="{{ route('payment.manual.submit') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order_id }}">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">{{ __('messages.transaction_id') }}</label>
            <input type="text" name="transaction_id" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500" required aria-required="true">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">{{ __('messages.transaction_date') }}</label>
            <input type="datetime-local" name="transaction_date" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500" required aria-required="true">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">{{ __('messages.upload_screenshot') }}</label>
            <input type="file" name="screenshot" accept="image/*,application/pdf" class="w-full border rounded p-2 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500" required @change="previewImage($event)" aria-required="true">
            <img id="screenshot-preview" class="mt-2 hidden max-w-xs mx-auto rounded shadow" />
        </div>
        <div class="mb-4">
            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
        </div>
        <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded flex items-center justify-center transition-colors duration-200" :disabled="loading" aria-disabled="loading">
            <span x-show="!loading">{{ __('messages.submit_payment') }}</span>
            <span x-show="loading" class="flex items-center">
                <svg class="animate-spin h-5 w-5 mr-3" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            </span>
        </button>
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
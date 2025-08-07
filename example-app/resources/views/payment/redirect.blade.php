<!-- resources/views/payment/redirect.blade.php -->
@if ($gateway === 'razorpay')
    <form id="paymentForm" action="{{ route('payment.callback', ['gateway' => 'razorpay']) }}" method="POST">
        @csrf
        <script src="https://checkout.razorpay.com/v1/checkout.js"
                data-key="{{ $paymentData['key'] }}"
                data-amount="{{ $paymentData['amount'] * 100 }}"
                data-currency="INR"
                data-order_id="{{ $paymentData['order_id'] }}"
                data-name="{{ $paymentData['name'] }}"
                data-prefill.email="{{ $paymentData['email'] }}">
        </script>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Pay Now</button>
    </form>
@else
    <form id="paymentForm" action="{{ $gatewayUrl }}" method="POST">
        @foreach ($paymentData as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
        <script>
            document.getElementById('paymentForm').submit();
        </script>
    </form>
@endif
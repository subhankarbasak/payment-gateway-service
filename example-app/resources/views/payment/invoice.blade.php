<!-- resources/views/payment/invoice.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Invoice - {{ $payment->order_id }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { text-align: center; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Payment Invoice</h1>
            <p>Order ID: {{ $payment->order_id }}</p>
        </div>
        <table class="table">
            <tr>
                <th>Amount</th>
                <td>{{ $payment->amount }} {{ $payment->currency }}</td>
            </tr>
            <tr>
                <th>Gateway</th>
                <td>{{ $payment->gateway ?? 'Manual' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $payment->status }}</td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td>{{ $payment->transaction_id ?? $payment->manual_transaction_id }}</td>
            </tr>
            <tr>
                <th>Date</th>
                <td>{{ $payment->created_at }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
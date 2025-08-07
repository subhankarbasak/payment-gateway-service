<?php

// app/Services/PaymentGateways/PaytmGateway.php

namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
// use Paytm\Checksum;
use paytm\paytmchecksum\PaytmChecksum as Checksum;

class PaytmGateway implements PaymentGatewayInterface
{
    public function initiatePayment(array $data): array
    {
        $paramList = [
            'MID' => config('services.paytm.merchant_id'),
            'ORDER_ID' => $data['order_id'],
            'TXN_AMOUNT' => $data['amount'],
            'CUST_ID' => $data['customer_email'],
            'INDUSTRY_TYPE_ID' => 'Retail',
            'WEBSITE' => config('services.paytm.website'),
            'CHANNEL_ID' => 'WEB',
            'CALLBACK_URL' => route('payment.callback', ['gateway' => 'paytm']),
        ];

        $paramList['CHECKSUMHASH'] = Checksum::generateSignature($paramList, config('services.paytm.merchant_key'));

        return [
            'gateway' => 'paytm',
            'order_id' => $data['order_id'],
            'form_data' => $paramList,
            'redirect_url' => config('services.paytm.env') === 'PROD'
                ? 'https://securegw.paytm.in/order/process'
                : 'https://securegw-stage.paytm.in/order/process',
        ];
    }

    public function handleCallback(Request $request): array
    {
        $checksum = $request->input('CHECKSUMHASH');
        $params = $request->except('CHECKSUMHASH');

        if (!Checksum::verifySignature($params, config('services.paytm.merchant_key'), $checksum)) {
            throw new \Exception('Invalid checksum');
        }

        return [
            'transaction_id' => $request->input('TXNID'),
            'status' => $request->input('STATUS') === 'TXN_SUCCESS' ? 'success' : 'failed',
            'order_id' => $request->input('ORDERID'),
        ];
    }
}
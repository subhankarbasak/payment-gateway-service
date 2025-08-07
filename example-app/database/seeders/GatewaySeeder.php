<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gateway;

class GatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gateway::create([
            'name' => 'ib_collect',
            'config' => [
                'merchant_id' => env('IB_COLLECT_MERCHANT_ID'),
                'api_key' => env('IB_COLLECT_API_KEY'),
                'secret' => env('IB_COLLECT_SECRET'),
                'gateway_url' => env('IB_COLLECT_GATEWAY_URL'),
                'callback_url' => env('IB_COLLECT_CALLBACK_URL'),
            ],
            'is_active' => true,
        ]);

        Gateway::create([
            'name' => 'razorpay',
            'config' => [
                'key' => env('RAZORPAY_KEY'),
                'secret' => env('RAZORPAY_SECRET'),
                'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
            ],
            'is_active' => true,
        ]);

        // Add Paytm and PhonePe similarly
    }
}

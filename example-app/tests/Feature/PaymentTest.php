<?php

// tests/Feature/PaymentTest.php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_initiate_payment()
    {
        $response = $this->postJson('/api/initiate-payment', [
            'application_id' => 'app1',
            'order_id' => 'ORD-123',
            'amount' => 1000,
            'return_url' => 'https://app1.yourdomain.com/response',
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'gateway' => 'razorpay',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('payments', ['order_id' => 'ORD-123', 'status' => 'pending']);
    }
}
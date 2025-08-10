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

    // tests/Feature/PaymentTest.php (additional test)
    public function test_payment_initiation_sends_sms()
    {
        $this->mock(\Twilio\Rest\Client::class, function ($mock) {
            $mock->shouldReceive('messages->create')->once();
        });

        $response = $this->postJson('/api/initiate-payment', [
            'application_id' => 'app1',
            'order_id' => 'ORD-123',
            'amount' => 1000,
            'currency' => 'INR',
            'return_url' => 'https://app1.yourdomain.com/response',
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '+1234567890',
            'gateway' => 'manual',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('payments', ['order_id' => 'ORD-123', 'status' => 'pending']);
    }

    public function test_language_switch()
    {
        $response = $this->get('/language/switch?locale=hi');
        $response->assertSessionHas('locale', 'hi');

        $response = $this->get(route('payment.manual.form', ['order_id' => 'ORD-123']));
        $response->assertSee(__('messages.manual_payment', [], 'hi'));
    }
}
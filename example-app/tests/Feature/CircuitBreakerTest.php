<?php

// tests/Feature/CircuitBreakerTest.php


namespace Tests\Feature;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class CircuitBreakerTest extends TestCase
{
    use RefreshDatabase;

    public function test_fallback_to_manual_on_circuit_open()
    {
        DB::table('circuit_breaker_logs')->insert([
            'gateway' => 'razorpay',
            'state' => 'open',
            'failure_count' => 3,
            'last_failure' => now(),
            'reset_at' => now()->addMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/initiate-payment', [
            'application_id' => 'app1',
            'order_id' => 'ORD-123',
            'amount' => 1000,
            'currency' => 'INR',
            'return_url' => 'https://app1.yourdomain.com/response',
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '+1234567890',
            'gateway' => 'razorpay',
        ]);

        $response->assertRedirect(route('payment.manual.form', ['order_id' => 'ORD-123']));
        $this->assertDatabaseHas('payments', ['order_id' => 'ORD-123', 'gateway' => 'manual']);
    }
}
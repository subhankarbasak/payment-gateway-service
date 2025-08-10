<?php

// tests/Unit/CircuitBreakerServiceTest.php


namespace Tests\Unit;

use App\Services\CircuitBreakerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CircuitBreakerServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_circuit_breaker_opens_after_max_failures()
    {
        $service = new CircuitBreakerService();
        $gateway = 'razorpay';

        for ($i = 0; $i < 3; $i++) {
            $service->recordFailure($gateway);
        }

        $this->assertFalse($service->canAttempt($gateway));
        $this->assertDatabaseHas('circuit_breaker_logs', [
            'gateway' => $gateway,
            'state' => 'open',
            'failure_count' => 3,
        ]);
    }

    public function test_circuit_breaker_resets_after_timeout()
    {
        $service = new CircuitBreakerService();
        $gateway = 'razorpay';

        \DB::table('circuit_breaker_logs')->insert([
            'gateway' => $gateway,
            'state' => 'open',
            'failure_count' => 3,
            'last_failure' => now()->subMinutes(10),
            'reset_at' => now()->subMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertTrue($service->canAttempt($gateway));
        $this->assertDatabaseHas('circuit_breaker_logs', [
            'gateway' => $gateway,
            'state' => 'half-open',
        ]);
    }
}
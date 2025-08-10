<?php

// app/Services/CircuitBreakerService.php


namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CircuitBreakerService
{
    protected $maxFailures = 3;
    protected $resetTimeout = 300; // 5 minutes in seconds

    public function canAttempt($gateway): bool
    {
        $breaker = DB::table('circuit_breaker_logs')->where('gateway', $gateway)->first();

        if (!$breaker) {
            $this->initializeBreaker($gateway);
            return true;
        }

        if ($breaker->state === 'open' && now()->lt($breaker->reset_at)) {
            Log::warning("Circuit breaker open for $gateway");
            return false;
        }

        if ($breaker->state === 'open' && now()->gte($breaker->reset_at)) {
            $this->setHalfOpen($gateway);
            return true;
        }

        return true;
    }

    public function recordFailure($gateway)
    {
        DB::transaction(function () use ($gateway) {
            $breaker = DB::table('circuit_breaker_logs')->where('gateway', $gateway)->first();

            $failureCount = ($breaker->failure_count ?? 0) + 1;

            if ($failureCount >= $this->maxFailures) {
                DB::table('circuit_breaker_logs')->updateOrInsert(
                    ['gateway' => $gateway],
                    [
                        'state' => 'open',
                        'failure_count' => $failureCount,
                        'last_failure' => now(),
                        'reset_at' => now()->addSeconds($this->resetTimeout),
                        'updated_at' => now(),
                    ]
                );
                Log::error("Circuit breaker opened for $gateway");
            } else {
                DB::table('circuit_breaker_logs')->updateOrInsert(
                    ['gateway' => $gateway],
                    [
                        'failure_count' => $failureCount,
                        'last_failure' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        });
    }

    public function recordSuccess($gateway)
    {
        DB::table('circuit_breaker_logs')->updateOrInsert(
            ['gateway' => $gateway],
            [
                'state' => 'closed',
                'failure_count' => 0,
                'last_failure' => null,
                'reset_at' => null,
                'updated_at' => now(),
            ]
        );
    }

    protected function initializeBreaker($gateway)
    {
        DB::table('circuit_breaker_logs')->insert([
            'gateway' => $gateway,
            'state' => 'closed',
            'failure_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function setHalfOpen($gateway)
    {
        DB::table('circuit_breaker_logs')->where('gateway', $gateway)->update([
            'state' => 'half-open',
            'updated_at' => now(),
        ]);
    }
}
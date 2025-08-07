<?php
// tests/Unit/PaymentServiceTest.php
namespace Tests\Unit;

use App\Models\Payment;
use App\Services\CurrencyService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_initiate_payment_with_currency()
    {
        $paymentRepository = Mockery::mock(\App\Repositories\Contracts\PaymentRepositoryInterface::class);
        $paymentRepository->shouldReceive('create')->andReturn(new Payment(['order_id' => 'ORD-123']));
        $gatewayRepository = Mockery::mock(\App\Repositories\Contracts\GatewayRepositoryInterface::class);
        $gatewayRepository->shouldReceive('findByName')->andReturn(new \App\Models\Gateway(['name' => 'razorpay', 'is_active' => true]));
        $paymentLogRepository = Mockery::mock(\App\Repositories\Contracts\PaymentLogRepositoryInterface::class);
        $paymentLogRepository->shouldReceive('createLog')->once();
        $currencyService = Mockery::mock(CurrencyService::class);
        $currencyService->shouldReceive('isSupportedByGateway')->andReturn(true);
        $currencyService->shouldReceive('convert')->andReturn(1000);

        $service = new PaymentService($paymentRepository, $gatewayRepository, $paymentLogRepository, $currencyService);
        $response = $service->initiatePayment([
            'order_id' => 'ORD-123',
            'application_id' => 'app1',
            'amount' => 1000,
            'currency' => 'USD',
            'gateway' => 'razorpay',
            'return_url' => 'https://app1.yourdomain.com/response',
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
        ]);

        $this->assertArrayHasKey('gateway', $response);
    }
}
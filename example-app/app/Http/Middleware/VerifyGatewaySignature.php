<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class VerifyGatewaySignature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $gateway): Response
    {try {
            switch ($gateway) {
                case 'razorpay':
                    $signature = $request->header('X-Razorpay-Signature');
                    $payload = $request->getContent();
                    $expectedSignature = hash_hmac('sha256', $payload, config('services.razorpay.webhook_secret'));
                    if (!hash_equals($signature, $expectedSignature)) {
                        throw new \Exception('Invalid Razorpay signature');
                    }
                    break;
                case 'paytm':
                    // Implement Paytm checksum verification
                    break;
                case 'phonepe':
                    // Implement PhonePe X-Verify header verification
                    break;
                // Add IB Collect verification if applicable
                default:
                    throw new \Exception('Unsupported gateway');
            }
        } catch (\Exception $e) {
            Log::error('Webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 403);
        }
        
        return $next($request);
    }
}

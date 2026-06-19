<?php

namespace App\Services\Integrations;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Stub gateway standing in for Razorpay (primary) / PayU (secondary).
 * Swap this binding in AppServiceProvider for a real SDK-backed driver.
 */
class FakePaymentGateway implements PaymentGateway
{
    public function __construct(private readonly string $provider = 'razorpay') {}

    public function name(): string
    {
        return $this->provider;
    }

    public function createIntent(Order $order): array
    {
        $token = 'tok_'.Str::random(24);
        Log::info("[payment:{$this->provider}] intent created", [
            'order' => $order->order_number,
            'amount' => $order->grand_total,
        ]);

        return [
            'provider' => $this->provider,
            'token' => $token,
            'amount' => (float) $order->grand_total,
            'currency' => 'INR',
            // In production the client SDK is initialised with this id; no card data touches our server.
            'checkout_url' => url("/payment/mock/{$order->order_number}?token={$token}"),
        ];
    }

    public function verify(array $payload): bool
    {
        // Mock driver trusts its own tokens; real driver verifies HMAC signature.
        return ! empty($payload['token']);
    }
}

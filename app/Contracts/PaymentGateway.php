<?php

namespace App\Contracts;

use App\Models\Order;

/**
 * Tokenized payment flow contract (Razorpay primary, PayU secondary).
 * Implementations should minimise PCI exposure by never persisting raw card data.
 */
interface PaymentGateway
{
    public function name(): string;

    /** Create a payment intent/order token for the given Order. */
    public function createIntent(Order $order): array;

    /** Verify a gateway callback signature/reference. */
    public function verify(array $payload): bool;
}

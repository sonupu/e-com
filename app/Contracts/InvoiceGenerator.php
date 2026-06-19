<?php

namespace App\Contracts;

use App\Models\Order;

/** GST-compliant invoice / IRP-compatible data structure generator (ClearTax-ready). */
interface InvoiceGenerator
{
    /** Build a GST-compliant invoice payload (IRN-ready) for an order. */
    public function generate(Order $order): array;
}

<?php

namespace App\Contracts;

use App\Models\Order;

/** Logistics contract (Shiprocket / Delhivery / direct carrier APIs). */
interface ShippingProvider
{
    public function name(): string;

    /** Create a shipment and return [tracking, carrier, label_url]. */
    public function createShipment(Order $order): array;

    /** Fetch current tracking status for a shipment. */
    public function track(string $tracking): array;
}

<?php

namespace App\Services\Integrations;

use App\Contracts\ShippingProvider;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/** Stub for Shiprocket / Delhivery / direct carrier APIs. */
class FakeShippingProvider implements ShippingProvider
{
    public function __construct(private readonly string $carrier = 'Shiprocket') {}

    public function name(): string
    {
        return $this->carrier;
    }

    public function createShipment(Order $order): array
    {
        $tracking = strtoupper(Str::random(3)).random_int(10000000, 99999999);
        Log::info("[shipping:{$this->carrier}] shipment created", [
            'order' => $order->order_number,
            'tracking' => $tracking,
        ]);

        return [
            'tracking' => $tracking,
            'carrier' => $this->carrier,
            'label_url' => url("/shipping/mock/label/{$tracking}.pdf"),
        ];
    }

    public function track(string $tracking): array
    {
        return [
            'tracking' => $tracking,
            'carrier' => $this->carrier,
            'status' => 'in_transit',
            'checkpoints' => [
                ['status' => 'picked_up', 'location' => 'Origin Hub'],
                ['status' => 'in_transit', 'location' => 'Sorting Center'],
            ],
        ];
    }
}

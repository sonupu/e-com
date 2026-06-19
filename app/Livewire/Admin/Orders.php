<?php

namespace App\Livewire\Admin;

use App\Contracts\ShippingProvider;
use App\Models\AuditLog;
use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Orders extends Component
{
    use WithPagination;

    public string $status = '';
    public ?int $openId = null;

    public function setStatus(int $id, string $status): void
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $status]);
        AuditLog::record('order.status', $order, ['status' => $status]);
    }

    public function markPaid(int $id): void
    {
        $order = Order::findOrFail($id);
        $order->update(['payment_status' => 'paid']);
        AuditLog::record('order.paid', $order);
    }

    public function createShipment(int $id, ShippingProvider $shipping): void
    {
        $order = Order::findOrFail($id);
        $result = $shipping->createShipment($order);
        $order->update([
            'shipment_tracking' => $result['tracking'],
            'shipment_carrier' => $result['carrier'],
            'status' => 'shipped',
        ]);
        AuditLog::record('order.shipped', $order, $result);
        session()->flash('status', "Shipment created via {$result['carrier']}: {$result['tracking']}");
    }

    public function render()
    {
        $orders = Order::with('user', 'items')
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->latest()->paginate(15);

        return view('livewire.admin.orders', ['orders' => $orders]);
    }
}

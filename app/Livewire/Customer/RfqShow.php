<?php

namespace App\Livewire\Customer;

use App\Models\Rfq;
use App\Services\OrderService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class RfqShow extends Component
{
    public Rfq $rfq;

    public function mount(Rfq $rfq): void
    {
        abort_unless($rfq->user_id === auth()->id() || auth()->user()->hasRole('admin'), 403);
        $this->rfq = $rfq->load('items', 'approvals.approver');
    }

    /** Customer accepts an approved quote → convert to order. */
    public function acceptQuote(OrderService $orders)
    {
        $address = auth()->user()->addresses()->where('is_default', true)->first()
            ?? auth()->user()->addresses()->first();

        if (! $address) {
            session()->flash('status', 'Please add an address before converting the quote.');

            return redirect()->route('customer.addresses');
        }

        $order = $orders->placeFromRfq($this->rfq->fresh()->load('items.product'), $address, $address);
        session()->flash('status', "Quote converted to order {$order->order_number}.");

        return redirect()->route('customer.orders.show', $order);
    }

    public function render()
    {
        return view('livewire.customer.rfq-show');
    }
}

<?php

namespace App\Livewire\Customer;

use App\Contracts\InvoiceGenerator;
use App\Models\Order;
use App\Services\Cart;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class OrderShow extends Component
{
    public Order $order;
    public bool $requestingReturn = false;
    public string $returnReason = '';
    public ?array $invoice = null;

    public function mount(Order $order): void
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->hasRole('admin'), 403);
        $this->order = $order->load('items', 'returns');
    }

    public function showInvoice(InvoiceGenerator $generator): void
    {
        $this->invoice = $generator->generate($this->order);
    }

    public function reorder(Cart $cart)
    {
        foreach ($this->order->items as $item) {
            if ($item->product_id) {
                $cart->add($item->product_id, $item->quantity);
            }
        }
        $this->dispatch('cart-updated');

        return redirect()->to('/cart');
    }

    public function submitReturn(): void
    {
        $this->validate(['returnReason' => 'required|string|min:5|max:1000']);

        $this->order->returns()->create([
            'return_number' => 'RET-'.strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'reason' => $this->returnReason,
            'status' => 'requested',
        ]);

        $this->requestingReturn = false;
        $this->returnReason = '';
        $this->order->refresh()->load('returns');
        session()->flash('status', 'Return request submitted.');
    }

    public function render()
    {
        return view('livewire.customer.order-show');
    }
}

<?php

namespace App\Livewire\Storefront;

use App\Contracts\PaymentGateway;
use App\Models\Address;
use App\Services\Cart;
use App\Services\OrderService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Checkout extends Component
{
    public ?int $shipping_address_id = null;
    public ?int $billing_address_id = null;
    public string $payment_method = 'razorpay';
    public string $notes = '';

    // Inline new-address fields
    public bool $addingAddress = false;
    public array $newAddress = [
        'label' => 'Home', 'name' => '', 'phone' => '', 'line1' => '', 'line2' => '',
        'city' => '', 'state' => '', 'pincode' => '', 'country' => 'India',
    ];

    public function mount(): void
    {
        $default = auth()->user()->addresses()->where('is_default', true)->first()
            ?? auth()->user()->addresses()->first();
        $this->shipping_address_id = $default?->id;
        $this->billing_address_id = $default?->id;
    }

    public function saveAddress(): void
    {
        $data = $this->validate([
            'newAddress.name' => 'required|string|max:255',
            'newAddress.phone' => 'required|string|max:20',
            'newAddress.line1' => 'required|string|max:255',
            'newAddress.city' => 'required|string|max:120',
            'newAddress.state' => 'required|string|max:120',
            'newAddress.pincode' => 'required|string|max:10',
        ])['newAddress'];

        $address = auth()->user()->addresses()->create(array_merge($this->newAddress, [
            'is_default' => auth()->user()->addresses()->count() === 0,
        ]));

        $this->shipping_address_id = $address->id;
        $this->billing_address_id ??= $address->id;
        $this->addingAddress = false;
        session()->flash('status', 'Address saved.');
    }

    public function placeOrder(OrderService $orders, PaymentGateway $gateway, Cart $cart)
    {
        $this->validate([
            'shipping_address_id' => 'required|exists:addresses,id',
            'billing_address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:razorpay,payu,credit,cod',
        ]);

        if ($cart->isEmpty()) {
            session()->flash('status', 'Your cart is empty.');

            return redirect()->to('/cart');
        }

        $shipping = Address::where('user_id', auth()->id())->findOrFail($this->shipping_address_id);
        $billing = Address::where('user_id', auth()->id())->findOrFail($this->billing_address_id);

        $order = $orders->placeFromCart(auth()->user(), $shipping, $billing, [
            'payment_method' => $this->payment_method,
            'notes' => $this->notes,
        ]);

        // Tokenized payment flow (stubbed) for online methods.
        if (in_array($this->payment_method, ['razorpay', 'payu'])) {
            $intent = $gateway->createIntent($order);
            session()->flash('status', "Order {$order->order_number} placed. Redirecting to {$intent['provider']} (mock).");
        } else {
            session()->flash('status', "Order {$order->order_number} placed successfully.");
        }

        return redirect()->to('/account/orders/'.$order->order_number);
    }

    public function render(Cart $cart)
    {
        return view('livewire.storefront.checkout', [
            'addresses' => auth()->user()->addresses,
            'lines' => $cart->lines(),
            'totals' => $cart->totals(),
            'creditAvailable' => auth()->user()->credit_available,
        ]);
    }
}

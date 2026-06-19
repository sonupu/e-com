<?php

namespace App\Services;

use App\Contracts\NotificationChannel;
use App\Models\Address;
use App\Models\AuditLog;
use App\Models\CreditTransaction;
use App\Models\Order;
use App\Models\Rfq;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly Cart $cart,
        private readonly NotificationChannel $notifier,
    ) {}

    /**
     * Place an order from the current session cart.
     *
     * @param  array{payment_method?:string,notes?:string}  $options
     */
    public function placeFromCart(User $user, Address $shipping, Address $billing, array $options = []): Order
    {
        $lines = $this->cart->lines();
        abort_if($lines->isEmpty(), 422, 'Cart is empty.');

        $totals = $this->cart->totals();
        $method = $options['payment_method'] ?? 'razorpay';

        $order = DB::transaction(function () use ($user, $lines, $totals, $shipping, $billing, $method, $options) {
            $order = Order::create([
                'order_number' => $this->number(),
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_status' => $method === 'credit' ? 'credit' : 'unpaid',
                'payment_method' => $method,
                'subtotal' => $totals['subtotal'],
                'tax_total' => $totals['tax_total'],
                'shipping_total' => 0,
                'discount_total' => 0,
                'grand_total' => $totals['grand_total'],
                'shipping_address' => $shipping->only(['name', 'phone', 'line1', 'line2', 'city', 'state', 'pincode', 'country']),
                'billing_address' => $billing->only(['name', 'phone', 'line1', 'line2', 'city', 'state', 'pincode', 'country']),
                'notes' => $options['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'sku' => $line['product']->sku,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'tax_rate' => $line['tax_rate'],
                    'line_total' => $line['line_total'],
                ]);
                $line['product']->decrement('stock', $line['quantity']);
            }

            if ($method === 'credit') {
                $this->chargeCredit($user, $order);
            }

            return $order;
        });

        $this->cart->clear();
        AuditLog::record('order.placed', $order, ['total' => $order->grand_total]);
        $this->notifier->send($user->phone ?? $user->email, 'order_confirmation', [
            'order' => $order->order_number,
            'total' => $order->grand_total,
        ]);

        return $order;
    }

    /** Convert an approved RFQ quote into an order. */
    public function placeFromRfq(Rfq $rfq, Address $shipping, Address $billing): Order
    {
        abort_unless($rfq->approval_status === 'approved', 422, 'Quote is not approved.');
        abort_if($rfq->isExpired(), 422, 'Quote has expired.');

        $order = DB::transaction(function () use ($rfq, $shipping, $billing) {
            $subtotal = 0.0;
            $tax = 0.0;

            $order = Order::create([
                'order_number' => $this->number(),
                'user_id' => $rfq->user_id,
                'rfq_id' => $rfq->id,
                'status' => 'confirmed',
                'payment_status' => 'unpaid',
                'payment_method' => 'razorpay',
                'shipping_address' => $shipping->only(['name', 'phone', 'line1', 'line2', 'city', 'state', 'pincode', 'country']),
                'billing_address' => $billing->only(['name', 'phone', 'line1', 'line2', 'city', 'state', 'pincode', 'country']),
                'placed_at' => now(),
            ]);

            foreach ($rfq->items as $item) {
                $unit = (float) ($item->quoted_price ?? 0);
                $rate = (float) ($item->product->tax_rate ?? 18);
                $lineTotal = round($unit * $item->quantity, 2);
                $subtotal += $lineTotal;
                $tax += round($lineTotal * $rate / 100, 2);

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'name' => $item->name,
                    'sku' => $item->product->sku ?? 'RFQ',
                    'unit_price' => $unit,
                    'quantity' => $item->quantity,
                    'tax_rate' => $rate,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update([
                'subtotal' => round($subtotal, 2),
                'tax_total' => round($tax, 2),
                'grand_total' => round($subtotal + $tax, 2),
            ]);

            $rfq->update(['status' => 'converted']);

            return $order;
        });

        AuditLog::record('order.from_rfq', $order, ['rfq' => $rfq->rfq_number]);

        return $order;
    }

    private function chargeCredit(User $user, Order $order): void
    {
        $user->increment('credit_used', $order->grand_total);
        CreditTransaction::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'type' => 'charge',
            'amount' => $order->grand_total,
            'balance' => $user->fresh()->credit_used,
            'note' => "Order {$order->order_number}",
        ]);
    }

    private function number(): string
    {
        return 'SO-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
    }
}

<?php

namespace App\Services\Integrations;

use App\Contracts\InvoiceGenerator;
use App\Models\Order;

/**
 * Builds a GST-compliant, IRP/IRN-ready invoice payload (ClearTax integration-ready).
 * Returns the data structure; PDF rendering / IRP submission is wired in later phases.
 */
class GstInvoiceGenerator implements InvoiceGenerator
{
    public function generate(Order $order): array
    {
        $order->loadMissing('items', 'user');

        $items = $order->items->map(function ($item) {
            $taxable = (float) $item->unit_price * $item->quantity;
            $tax = round($taxable * (float) $item->tax_rate / 100, 2);

            return [
                'description' => $item->name,
                'hsn_sac' => null, // populated from PIM in production
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'taxable_value' => $taxable,
                'gst_rate' => (float) $item->tax_rate,
                'gst_amount' => $tax,
                'total' => round($taxable + $tax, 2),
            ];
        })->all();

        return [
            'document_type' => 'INV',
            'invoice_number' => 'INV-'.$order->order_number,
            'invoice_date' => optional($order->placed_at)->toDateString(),
            'seller' => [
                'legal_name' => config('app.name'),
                'gstin' => config('app.company_gstin', 'UNREGISTERED'),
            ],
            'buyer' => [
                'legal_name' => $order->user->company_name ?: $order->user->name,
                'gstin' => $order->user->gstin,
            ],
            'line_items' => $items,
            'totals' => [
                'taxable_value' => (float) $order->subtotal,
                'tax_total' => (float) $order->tax_total,
                'shipping' => (float) $order->shipping_total,
                'discount' => (float) $order->discount_total,
                'grand_total' => (float) $order->grand_total,
            ],
            'irn' => null, // assigned by IRP on submission
        ];
    }
}

<?php

namespace App\Livewire\Distributor;

use App\Models\Product;
use App\Models\StockRequest;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class StockRequests extends Component
{
    public ?int $product_id = null;
    public int $quantity = 1;
    public string $note = '';

    public function submit(): void
    {
        $this->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        StockRequest::create([
            'request_number' => 'STK-'.strtoupper(Str::random(6)),
            'requested_by' => auth()->id(),
            'distributor_id' => auth()->id(),
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
            'note' => $this->note ?: null,
            'status' => 'requested',
        ]);

        $this->reset('product_id', 'quantity', 'note');
        $this->quantity = 1;
        session()->flash('status', 'Stock request submitted.');
    }

    public function markFulfilled(int $id): void
    {
        StockRequest::where('distributor_id', auth()->id())->where('id', $id)->update(['status' => 'fulfilled']);
    }

    public function render()
    {
        return view('livewire.distributor.stock-requests', [
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku']),
            'requests' => StockRequest::with('product')->where('distributor_id', auth()->id())->latest()->get(),
        ]);
    }
}

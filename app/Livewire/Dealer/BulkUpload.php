<?php

namespace App\Livewire\Dealer;

use App\Models\Product;
use App\Services\Cart;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.panel')]
class BulkUpload extends Component
{
    use WithFileUploads;

    public $file;

    /** @var array<int,array{sku:string,qty:int,product:?Product,matched:bool}> */
    public array $rows = [];
    public bool $parsed = false;

    public function parse(): void
    {
        $this->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($this->file->getRealPath(), 'r');
        $rows = [];
        $first = true;
        while (($data = fgetcsv($handle)) !== false) {
            if ($first) {
                $first = false;
                // Skip header row if it looks like one.
                if (! is_numeric($data[1] ?? '')) {
                    continue;
                }
            }
            $sku = trim($data[0] ?? '');
            $qty = (int) ($data[1] ?? 0);
            if ($sku === '' || $qty < 1) {
                continue;
            }
            $product = Product::where('sku', $sku)->first();
            $rows[] = ['sku' => $sku, 'qty' => $qty, 'product' => $product, 'matched' => (bool) $product];
        }
        fclose($handle);

        $this->rows = $rows;
        $this->parsed = true;
    }

    public function addAllToCart(Cart $cart)
    {
        $added = 0;
        foreach ($this->rows as $row) {
            if ($row['matched'] && $row['product']) {
                $cart->add($row['product']->id, $row['qty']);
                $added++;
            }
        }
        $this->dispatch('cart-updated');
        session()->flash('status', "{$added} line item(s) added to cart.");

        return redirect()->to('/cart');
    }

    public function render()
    {
        return view('livewire.dealer.bulk-upload');
    }
}

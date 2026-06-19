<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\RfqService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class RfqForm extends Component
{
    /** @var array<int,array{product_id:?int,name:string,quantity:int,target_price:?string}> */
    public array $items = [];
    public string $notes = '';

    // Guest contact details (so non-registered buyers can still request quotes)
    public string $contact_name = '';
    public string $contact_email = '';
    public string $contact_phone = '';

    public function mount(): void
    {
        if ($pid = request('product')) {
            $product = Product::find($pid);
            if ($product) {
                $this->items[] = ['product_id' => $product->id, 'name' => $product->name, 'quantity' => 10, 'target_price' => null];
            }
        }
        if (empty($this->items)) {
            $this->addRow();
        }
        if ($user = auth()->user()) {
            $this->contact_name = $user->name;
            $this->contact_email = $user->email;
            $this->contact_phone = $user->phone ?? '';
        }
    }

    public function addRow(): void
    {
        $this->items[] = ['product_id' => null, 'name' => '', 'quantity' => 1, 'target_price' => null];
    }

    public function removeRow(int $i): void
    {
        unset($this->items[$i]);
        $this->items = array_values($this->items);
        if (empty($this->items)) {
            $this->addRow();
        }
    }

    public function submit(RfqService $rfqService)
    {
        $rules = [
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.target_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
        ];
        if (! auth()->check()) {
            $rules['contact_name'] = 'required|string|max:255';
            $rules['contact_email'] = 'required|email';
            $rules['contact_phone'] = 'required|string|max:20';
        }
        $this->validate($rules);

        // Guests must register/login to track quotes; redirect with intent.
        if (! auth()->check()) {
            session()->put('pending_rfq', [
                'items' => $this->items,
                'notes' => $this->notes,
                'contact' => ['name' => $this->contact_name, 'email' => $this->contact_email, 'phone' => $this->contact_phone],
            ]);
            session()->flash('status', 'Please sign in or register to submit and track your quote.');

            return redirect()->route('register');
        }

        $rfq = $rfqService->create(auth()->user(), $this->items, $this->notes ?: null);

        session()->flash('status', "Quote request {$rfq->rfq_number} submitted. Our team will respond shortly.");

        return redirect()->to('/account/rfqs/'.$rfq->rfq_number);
    }

    public function render()
    {
        return view('livewire.storefront.rfq-form');
    }
}

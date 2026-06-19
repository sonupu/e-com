<?php

namespace App\Livewire\Customer;

use App\Models\Address;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Addresses extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;

    public array $form = [
        'label' => 'Home', 'name' => '', 'phone' => '', 'line1' => '', 'line2' => '',
        'city' => '', 'state' => '', 'pincode' => '', 'country' => 'India', 'is_default' => false,
    ];

    protected function rules(): array
    {
        return [
            'form.label' => 'required|string|max:50',
            'form.name' => 'required|string|max:255',
            'form.phone' => 'required|string|max:20',
            'form.line1' => 'required|string|max:255',
            'form.line2' => 'nullable|string|max:255',
            'form.city' => 'required|string|max:120',
            'form.state' => 'required|string|max:120',
            'form.pincode' => 'required|string|max:10',
        ];
    }

    public function create(): void
    {
        $this->reset('form', 'editingId');
        $this->form['country'] = 'India';
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $address = Address::where('user_id', auth()->id())->findOrFail($id);
        $this->editingId = $id;
        $this->form = $address->only(array_keys($this->form));
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->form['is_default']) {
            Address::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        Address::updateOrCreate(
            ['id' => $this->editingId, 'user_id' => auth()->id()],
            array_merge($this->form, ['user_id' => auth()->id()]),
        );

        $this->showForm = false;
        session()->flash('status', 'Address saved.');
    }

    public function delete(int $id): void
    {
        Address::where('user_id', auth()->id())->where('id', $id)->delete();
    }

    public function render()
    {
        return view('livewire.customer.addresses', [
            'addresses' => Address::where('user_id', auth()->id())->latest()->get(),
        ]);
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\Promotion;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Promotions extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;
    public array $form = [
        'name' => '', 'code' => '', 'type' => 'percent', 'value' => 0,
        'min_order' => 0, 'starts_at' => null, 'ends_at' => null, 'is_active' => true,
    ];

    protected function rules(): array
    {
        $unique = $this->editingId ? ',' . $this->editingId : '';

        return [
            'form.name' => 'required|string|max:255',
            'form.code' => "required|string|max:40|unique:promotions,code{$unique}",
            'form.type' => 'required|in:percent,fixed',
            'form.value' => 'required|numeric|min:0',
            'form.min_order' => 'numeric|min:0',
            'form.starts_at' => 'nullable|date',
            'form.ends_at' => 'nullable|date',
        ];
    }

    public function create(): void
    {
        $this->reset('form', 'editingId');
        $this->form['type'] = 'percent';
        $this->form['is_active'] = true;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $promo = Promotion::findOrFail($id);
        $this->editingId = $id;
        $this->form = [
            'name' => $promo->name, 'code' => $promo->code, 'type' => $promo->type,
            'value' => (float) $promo->value, 'min_order' => (float) $promo->min_order,
            'starts_at' => $promo->starts_at?->toDateString(), 'ends_at' => $promo->ends_at?->toDateString(),
            'is_active' => $promo->is_active,
        ];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();
        Promotion::updateOrCreate(['id' => $this->editingId], $this->form);
        $this->showForm = false;
        session()->flash('status', 'Promotion saved.');
    }

    public function toggle(int $id): void
    {
        $promo = Promotion::findOrFail($id);
        $promo->update(['is_active' => ! $promo->is_active]);
    }

    public function render()
    {
        return view('livewire.admin.promotions', ['promotions' => Promotion::latest()->get()]);
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Categories extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;
    public array $form = ['name' => '', 'parent_id' => '', 'description' => '', 'is_active' => true, 'sort_order' => 0];

    protected function rules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.parent_id' => 'nullable|exists:categories,id',
            'form.description' => 'nullable|string|max:500',
            'form.sort_order' => 'integer|min:0',
        ];
    }

    public function create(): void
    {
        $this->reset('form', 'editingId');
        $this->form['is_active'] = true;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $cat = Category::findOrFail($id);
        $this->editingId = $id;
        $this->form = $cat->only(array_keys($this->form));
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();
        $data = $this->form;
        $data['parent_id'] = $data['parent_id'] ?: null;
        $data['slug'] = $this->editingId ? Category::find($this->editingId)->slug : Str::slug($data['name']);

        Category::updateOrCreate(['id' => $this->editingId], $data);
        $this->showForm = false;
        session()->flash('status', 'Category saved.');
    }

    public function render()
    {
        return view('livewire.admin.categories', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->get(),
            'parents' => Category::whereNull('parent_id')->orderBy('name')->get(),
        ]);
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\CmsPage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Pages extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;
    public array $form = ['title' => '', 'group' => 'general', 'body' => '', 'is_published' => true];

    protected function rules(): array
    {
        return [
            'form.title' => 'required|string|max:255',
            'form.group' => 'required|string|max:40',
            'form.body' => 'nullable|string',
        ];
    }

    public function create(): void
    {
        $this->reset('form', 'editingId');
        $this->form['group'] = 'general';
        $this->form['is_published'] = true;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $page = CmsPage::findOrFail($id);
        $this->editingId = $id;
        $this->form = $page->only(array_keys($this->form));
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();
        $data = $this->form;
        $data['slug'] = $this->editingId ? CmsPage::find($this->editingId)->slug : Str::slug($data['title']);
        CmsPage::updateOrCreate(['id' => $this->editingId], $data);
        $this->showForm = false;
        session()->flash('status', 'Page saved.');
    }

    public function render()
    {
        return view('livewire.admin.pages', ['pages' => CmsPage::orderBy('group')->orderBy('title')->get()]);
    }
}

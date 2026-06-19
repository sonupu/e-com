<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('components.layouts.panel')]
class Users extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public ?int $editingId = null;

    public array $form = ['role' => '', 'price_tier' => 'retail', 'credit_limit' => 0, 'is_active' => true];

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $id;
        $this->form = [
            'role' => $user->roles->first()?->name ?? '',
            'price_tier' => $user->price_tier,
            'credit_limit' => (float) $user->credit_limit,
            'is_active' => $user->is_active,
        ];
    }

    public function save(): void
    {
        $this->validate([
            'form.role' => 'required|exists:roles,name',
            'form.price_tier' => 'required|in:retail,silver,gold,platinum',
            'form.credit_limit' => 'required|numeric|min:0',
        ]);

        $user = User::findOrFail($this->editingId);
        $user->update([
            'price_tier' => $this->form['price_tier'],
            'credit_limit' => $this->form['credit_limit'],
            'is_active' => $this->form['is_active'],
        ]);
        $user->syncRoles([$this->form['role']]);

        AuditLog::record('user.updated', $user, $this->form);
        $this->editingId = null;
        session()->flash('status', 'User updated.');
    }

    public function render()
    {
        $users = User::with('roles')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%"))
            ->when($this->roleFilter, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('name', $this->roleFilter)))
            ->latest()->paginate(15);

        return view('livewire.admin.users', [
            'users' => $users,
            'roles' => Role::pluck('name'),
        ]);
    }
}

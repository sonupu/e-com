<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Audit extends Component
{
    use WithPagination;

    public string $action = '';

    public function render()
    {
        $logs = AuditLog::with('user')
            ->when($this->action, fn ($q) => $q->where('action', 'like', "%{$this->action}%"))
            ->latest()->paginate(25);

        return view('livewire.admin.audit', [
            'logs' => $logs,
            'actions' => AuditLog::distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}

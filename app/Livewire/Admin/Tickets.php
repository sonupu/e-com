<?php

namespace App\Livewire\Admin;

use App\Models\SupportTicket;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Tickets extends Component
{
    public string $statusFilter = '';
    public ?int $openId = null;
    public string $reply = '';

    public function setStatus(int $id, string $status): void
    {
        SupportTicket::findOrFail($id)->update(['status' => $status]);
    }

    public function sendReply(int $id): void
    {
        $this->validate(['reply' => 'required|string|max:2000']);
        $ticket = SupportTicket::findOrFail($id);
        $ticket->replies()->create(['user_id' => auth()->id(), 'message' => $this->reply]);
        $ticket->update(['status' => 'pending']);
        $this->reply = '';
    }

    public function render()
    {
        $tickets = SupportTicket::with('user', 'replies.user')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()->get();

        return view('livewire.admin.tickets', ['tickets' => $tickets]);
    }
}

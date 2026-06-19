<?php

namespace App\Livewire\Customer;

use App\Models\SupportTicket;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Tickets extends Component
{
    public bool $showForm = false;
    public string $subject = '';
    public string $message = '';
    public string $priority = 'normal';

    public ?int $openTicketId = null;
    public string $reply = '';

    public function createTicket(): void
    {
        $this->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'priority' => 'required|in:low,normal,high,urgent',
        ]);

        SupportTicket::create([
            'ticket_number' => 'TKT-'.strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'subject' => $this->subject,
            'message' => $this->message,
            'priority' => $this->priority,
            'status' => 'open',
        ]);

        $this->reset('subject', 'message', 'priority', 'showForm');
        $this->priority = 'normal';
        session()->flash('status', 'Support ticket created.');
    }

    public function sendReply(int $ticketId): void
    {
        $this->validate(['reply' => 'required|string|max:2000']);
        $ticket = SupportTicket::where('user_id', auth()->id())->findOrFail($ticketId);
        $ticket->replies()->create(['user_id' => auth()->id(), 'message' => $this->reply]);
        $ticket->update(['status' => 'pending']);
        $this->reply = '';
    }

    public function render()
    {
        return view('livewire.customer.tickets', [
            'tickets' => SupportTicket::with('replies.user')->where('user_id', auth()->id())->latest()->get(),
        ]);
    }
}

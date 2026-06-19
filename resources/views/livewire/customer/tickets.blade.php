<div>
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-500">Raise and track support requests.</p>
        <button wire:click="$toggle('showForm')" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ New ticket</button>
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-brand-200 bg-white p-5 mb-6 space-y-3">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Subject</label>
                <input type="text" wire:model="subject" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('subject') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Message</label>
                <textarea wire:model="message" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                @error('message') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Priority</label>
                <select wire:model="priority" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="low">Low</option><option value="normal">Normal</option>
                    <option value="high">High</option><option value="urgent">Urgent</option>
                </select>
            </div>
            <button wire:click="createTicket" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium">Submit ticket</button>
        </div>
    @endif

    <div class="space-y-3">
        @forelse ($tickets as $ticket)
            <div class="rounded-xl border border-slate-200 bg-white" wire:key="tkt-{{ $ticket->id }}">
                <button wire:click="$set('openTicketId', {{ $openTicketId === $ticket->id ? 'null' : $ticket->id }})" class="w-full flex items-center justify-between px-5 py-3 text-left">
                    <div>
                        <span class="font-medium text-slate-800">{{ $ticket->subject }}</span>
                        <span class="block text-xs text-slate-400">{{ $ticket->ticket_number }} · {{ $ticket->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge :color="$ticket->priority === 'urgent' ? 'red' : 'slate'">{{ ucfirst($ticket->priority) }}</x-badge>
                        <x-badge :color="$ticket->status === 'resolved' ? 'green' : 'amber'">{{ ucfirst($ticket->status) }}</x-badge>
                    </div>
                </button>
                @if ($openTicketId === $ticket->id)
                    <div class="border-t border-slate-100 px-5 py-4 space-y-3">
                        <p class="text-sm text-slate-600">{{ $ticket->message }}</p>
                        @foreach ($ticket->replies as $r)
                            <div class="text-sm rounded-lg p-3 {{ $r->user_id === auth()->id() ? 'bg-slate-50' : 'bg-brand-50' }}">
                                <span class="font-medium text-slate-700">{{ $r->user->name }}</span>
                                <span class="text-xs text-slate-400">· {{ $r->created_at->diffForHumans() }}</span>
                                <p class="text-slate-600 mt-1">{{ $r->message }}</p>
                            </div>
                        @endforeach
                        @if ($ticket->status !== 'closed')
                            <div class="flex gap-2">
                                <input type="text" wire:model="reply" wire:keydown.enter="sendReply({{ $ticket->id }})" placeholder="Type a reply…" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <button wire:click="sendReply({{ $ticket->id }})" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white">Send</button>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">No tickets yet.</div>
        @endforelse
    </div>
</div>

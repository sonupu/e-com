<div>
    <div class="flex items-center gap-3 mb-4">
        <label class="text-sm text-slate-500">Filter</label>
        <select wire:model.live="statusFilter" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <option value="">All statuses</option>
            @foreach (['open','pending','resolved','closed'] as $s) <option value="{{ $s }}">{{ ucfirst($s) }}</option> @endforeach
        </select>
    </div>

    <div class="space-y-3">
        @forelse ($tickets as $ticket)
            <div class="rounded-xl border border-slate-200 bg-white" wire:key="atkt-{{ $ticket->id }}">
                <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3">
                    <button wire:click="$set('openId', {{ $openId === $ticket->id ? 'null' : $ticket->id }})" class="text-left">
                        <span class="font-medium text-slate-800">{{ $ticket->subject }}</span>
                        <span class="block text-xs text-slate-400">{{ $ticket->ticket_number }} · {{ $ticket->user->name }} · {{ $ticket->created_at->diffForHumans() }}</span>
                    </button>
                    <div class="flex items-center gap-2">
                        <x-badge :color="$ticket->priority === 'urgent' ? 'red' : 'slate'">{{ ucfirst($ticket->priority) }}</x-badge>
                        <select wire:change="setStatus({{ $ticket->id }}, $event.target.value)" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                            @foreach (['open','pending','resolved','closed'] as $s) <option value="{{ $s }}" @selected($ticket->status === $s)>{{ ucfirst($s) }}</option> @endforeach
                        </select>
                    </div>
                </div>
                @if ($openId === $ticket->id)
                    <div class="border-t border-slate-100 px-5 py-4 space-y-3">
                        <p class="text-sm text-slate-600">{{ $ticket->message }}</p>
                        @foreach ($ticket->replies as $r)
                            <div class="text-sm rounded-lg p-3 {{ $r->user_id === $ticket->user_id ? 'bg-slate-50' : 'bg-brand-50' }}">
                                <span class="font-medium text-slate-700">{{ $r->user->name }}</span> <span class="text-xs text-slate-400">· {{ $r->created_at->diffForHumans() }}</span>
                                <p class="text-slate-600 mt-1">{{ $r->message }}</p>
                            </div>
                        @endforeach
                        <div class="flex gap-2">
                            <input type="text" wire:model="reply" wire:keydown.enter="sendReply({{ $ticket->id }})" placeholder="Reply to customer…" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <button wire:click="sendReply({{ $ticket->id }})" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white">Send</button>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">No service requests.</div>
        @endforelse
    </div>
</div>

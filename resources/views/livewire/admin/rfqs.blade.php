<div>
    <p class="text-sm text-slate-500 mb-4">Review quote requests, set per-line pricing, and run the multi-level approval workflow.</p>

    <div class="space-y-3">
        @forelse ($rfqs as $rfq)
            <div class="rounded-xl border border-slate-200 bg-white" wire:key="rfq-{{ $rfq->id }}">
                <button wire:click="open({{ $rfq->id }})" class="w-full flex flex-wrap items-center justify-between gap-2 px-5 py-3 text-left">
                    <div>
                        <span class="font-medium text-slate-800">{{ $rfq->rfq_number }}</span>
                        <span class="block text-xs text-slate-400">{{ $rfq->user->name }} · {{ $rfq->items->count() }} items · {{ $rfq->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge color="blue">{{ str($rfq->status)->headline() }}</x-badge>
                        <x-badge :color="$rfq->approval_status === 'approved' ? 'green' : ($rfq->approval_status === 'rejected' ? 'red' : 'amber')">{{ ucfirst($rfq->approval_status) }}</x-badge>
                    </div>
                </button>

                @if ($openId === $rfq->id)
                    <div class="border-t border-slate-100 p-5 grid lg:grid-cols-[1fr_300px] gap-6">
                        <div>
                            <h4 class="text-sm font-semibold text-slate-700 mb-2">Line pricing</h4>
                            <table class="w-full text-sm">
                                <thead class="text-slate-500"><tr>
                                    <th scope="col" class="text-left py-1.5 font-medium">Item</th>
                                    <th scope="col" class="text-right py-1.5 font-medium">Qty</th>
                                    <th scope="col" class="text-right py-1.5 font-medium">Target</th>
                                    <th scope="col" class="text-right py-1.5 font-medium">Quote (₹)</th>
                                </tr></thead>
                                <tbody>
                                    @foreach ($rfq->items as $item)
                                        <tr wire:key="qi-{{ $item->id }}">
                                            <td class="py-1.5 pr-2">{{ $item->name }}</td>
                                            <td class="py-1.5 text-right">{{ $item->quantity }}</td>
                                            <td class="py-1.5 text-right text-slate-400">{{ $item->target_price ? '₹'.number_format($item->target_price, 2) : '—' }}</td>
                                            <td class="py-1.5 text-right"><input type="number" step="0.01" wire:model="quotes.{{ $item->id }}" class="w-28 rounded-lg border border-slate-300 px-2 py-1 text-sm text-right"></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-3 flex items-end gap-3">
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Valid until</label>
                                    <input type="date" wire:model="validUntil" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @error('validUntil') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <button wire:click="saveQuote({{ $rfq->id }})" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium">Save quote</button>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-slate-700 mb-2">Approval workflow</h4>
                            <div class="space-y-2">
                                @foreach ($rfq->approvals as $approval)
                                    <div class="rounded-lg border border-slate-200 p-3">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium">Level {{ $approval->level }}</span>
                                            <x-badge :color="$approval->status === 'approved' ? 'green' : ($approval->status === 'rejected' ? 'red' : 'amber')">{{ ucfirst($approval->status) }}</x-badge>
                                        </div>
                                        @if ($approval->status === 'pending' && $rfq->status === 'quoted')
                                            <div class="mt-2 flex gap-2">
                                                <button wire:click="decide({{ $rfq->id }}, {{ $approval->level }}, true)" class="flex-1 rounded-lg bg-green-600 px-3 py-1.5 text-xs text-white">Approve</button>
                                                <button wire:click="decide({{ $rfq->id }}, {{ $approval->level }}, false)" class="flex-1 rounded-lg bg-red-600 px-3 py-1.5 text-xs text-white">Reject</button>
                                            </div>
                                        @elseif ($approval->approver)
                                            <p class="text-xs text-slate-400 mt-1">by {{ $approval->approver->name }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            @if ($rfq->status === 'quoted')
                                <input type="text" wire:model="decisionComment" placeholder="Decision comment (optional)" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">No quote requests yet.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $rfqs->links() }}</div>
</div>

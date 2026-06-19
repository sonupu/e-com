<div>
    <p class="text-sm text-slate-500 mb-4">Dealers in your territory. Toggle status to enable or suspend ordering.</p>
    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        @if ($dealers->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No dealers yet. <a href="{{ route('distributor.onboarding') }}" class="text-brand-700">Onboard one →</a></p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500"><tr>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Dealer</th>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Tier</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Orders</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Revenue</th>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                    <th scope="col" class="px-5 py-2.5"></th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($dealers as $dealer)
                        <tr>
                            <td class="px-5 py-3"><span class="font-medium text-slate-800">{{ $dealer->company_name ?: $dealer->name }}</span><span class="block text-xs text-slate-400">{{ $dealer->email }}</span></td>
                            <td class="px-5 py-3"><x-badge color="brand">{{ ucfirst($dealer->price_tier) }}</x-badge></td>
                            <td class="px-5 py-3 text-right">{{ $dealer->orders_count }}</td>
                            <td class="px-5 py-3 text-right font-medium">₹{{ number_format($dealer->orders_sum_grand_total ?? 0, 2) }}</td>
                            <td class="px-5 py-3"><x-badge :color="$dealer->is_active ? 'green' : 'red'">{{ $dealer->is_active ? 'Active' : 'Suspended' }}</x-badge></td>
                            <td class="px-5 py-3 text-right"><button wire:click="toggleActive({{ $dealer->id }})" class="text-brand-700 hover:underline">{{ $dealer->is_active ? 'Suspend' : 'Activate' }}</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

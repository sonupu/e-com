<div>
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <input type="search" wire:model.live.debounce.400ms="search" placeholder="Search users…" class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64">
        <select wire:model.live="roleFilter" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All roles</option>
            @foreach ($roles as $r) <option value="{{ $r }}">{{ ucfirst($r) }}</option> @endforeach
        </select>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">User</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Role</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Tier</th>
                <th scope="col" class="text-right px-5 py-2.5 font-medium">Credit limit</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                <th scope="col" class="px-5 py-2.5"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $user)
                    <tr class="hover:bg-slate-50 align-top">
                        <td class="px-5 py-3"><span class="font-medium text-slate-800">{{ $user->name }}</span><span class="block text-xs text-slate-400">{{ $user->email }}</span></td>
                        @if ($editingId === $user->id)
                            <td class="px-5 py-3" colspan="4">
                                <div class="grid sm:grid-cols-4 gap-2">
                                    <select wire:model="form.role" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                        @foreach ($roles as $r) <option value="{{ $r }}">{{ ucfirst($r) }}</option> @endforeach
                                    </select>
                                    <select wire:model="form.price_tier" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                        <option value="retail">Retail</option><option value="silver">Silver</option><option value="gold">Gold</option><option value="platinum">Platinum</option>
                                    </select>
                                    <input type="number" step="0.01" wire:model="form.credit_limit" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm" placeholder="Credit limit">
                                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300"> Active</label>
                                </div>
                            </td>
                        @else
                            <td class="px-5 py-3"><x-badge color="brand">{{ ucfirst($user->roles->first()?->name ?? '—') }}</x-badge></td>
                            <td class="px-5 py-3 capitalize">{{ $user->price_tier }}</td>
                            <td class="px-5 py-3 text-right">₹{{ number_format($user->credit_limit, 2) }}</td>
                            <td class="px-5 py-3"><x-badge :color="$user->is_active ? 'green' : 'red'">{{ $user->is_active ? 'Active' : 'Suspended' }}</x-badge></td>
                        @endif
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            @if ($editingId === $user->id)
                                <button wire:click="save" class="text-green-700 font-medium hover:underline">Save</button>
                                <button wire:click="$set('editingId', null)" class="ml-2 text-slate-400">Cancel</button>
                            @else
                                <button wire:click="edit({{ $user->id }})" class="text-brand-700 hover:underline">Edit</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</div>

<div>
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-500">Manage CMS content — legal notices, company pages, FAQs.</p>
        <button wire:click="create" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ New page</button>
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-brand-200 bg-white p-5 mb-6 space-y-3">
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="block text-xs text-slate-500 mb-1">Title</label><input type="text" wire:model="form.title" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@error('form.title')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-xs text-slate-500 mb-1">Group</label><select wire:model="form.group" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="general">General</option><option value="company">Company</option><option value="legal">Legal</option><option value="support">Support</option></select></div>
            </div>
            <div><label class="block text-xs text-slate-500 mb-1">Body (HTML allowed)</label><textarea wire:model="form.body" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="form.is_published" class="rounded border-slate-300"> Published</label>
            <div class="flex gap-2">
                <button wire:click="save" class="rounded-lg bg-brand-600 px-5 py-2 text-sm text-white font-medium">Save page</button>
                <button wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Title</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Group</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">URL</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                <th scope="col" class="px-5 py-2.5"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($pages as $page)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-800">{{ $page->title }}</td>
                        <td class="px-5 py-3 capitalize">{{ $page->group }}</td>
                        <td class="px-5 py-3"><a href="{{ url('/page/'.$page->slug) }}" target="_blank" class="text-brand-700 hover:underline font-mono text-xs">/page/{{ $page->slug }}</a></td>
                        <td class="px-5 py-3"><x-badge :color="$page->is_published ? 'green' : 'slate'">{{ $page->is_published ? 'Published' : 'Draft' }}</x-badge></td>
                        <td class="px-5 py-3 text-right"><button wire:click="edit({{ $page->id }})" class="text-brand-700 hover:underline">Edit</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

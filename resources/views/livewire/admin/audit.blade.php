<div>
    <div class="flex items-center gap-3 mb-4">
        <p class="text-sm text-slate-500 flex-1">Security &amp; activity log (CERT-In aligned, 180-day retention policy).</p>
        <select wire:model.live="action" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <option value="">All actions</option>
            @foreach ($actions as $a) <option value="{{ $a }}">{{ $a }}</option> @endforeach
        </select>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Time</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">User</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Action</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Subject</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">IP</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d M H:i') }}</td>
                        <td class="px-5 py-3">{{ $log->user->name ?? 'System' }}</td>
                        <td class="px-5 py-3"><span class="font-mono text-xs bg-slate-100 px-2 py-0.5 rounded">{{ $log->action }}</span></td>
                        <td class="px-5 py-3 text-slate-500 text-xs">{{ $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—' }}</td>
                        <td class="px-5 py-3 text-slate-400 font-mono text-xs">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500 text-sm">No audit entries.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>

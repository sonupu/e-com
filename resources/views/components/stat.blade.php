@props(['label', 'value', 'sub' => null, 'icon' => null])

<div class="rounded-xl border border-slate-200 bg-white p-5">
    <div class="flex items-center justify-between">
        <span class="text-sm text-slate-500">{{ $label }}</span>
        @if ($icon) <span class="text-lg text-slate-300" aria-hidden="true">{{ $icon }}</span> @endif
    </div>
    <div class="mt-2 text-2xl font-bold text-slate-900">{{ $value }}</div>
    @if ($sub) <div class="mt-1 text-xs text-slate-400">{{ $sub }}</div> @endif
</div>

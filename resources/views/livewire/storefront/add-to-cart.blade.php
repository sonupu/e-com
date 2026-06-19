<div class="flex items-center gap-2">
    @if ($showQty)
        <label class="sr-only" for="qty-{{ $productId }}">Quantity</label>
        <input id="qty-{{ $productId }}" type="number" min="1" wire:model="quantity"
               class="w-20 rounded-lg border border-slate-300 px-2 py-2 text-sm">
    @endif
    <button wire:click="add" wire:loading.attr="disabled"
            class="flex-1 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700 disabled:opacity-60">
        <span wire:loading.remove wire:target="add">Add to cart</span>
        <span wire:loading wire:target="add">Adding…</span>
    </button>
</div>

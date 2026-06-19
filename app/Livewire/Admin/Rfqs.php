<?php

namespace App\Livewire\Admin;

use App\Models\Rfq;
use App\Services\RfqService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Rfqs extends Component
{
    use WithPagination;

    public ?int $openId = null;

    /** @var array<int,float> rfqItemId => quoted price */
    public array $quotes = [];
    public ?string $validUntil = null;
    public string $decisionComment = '';

    public function open(int $id): void
    {
        $this->openId = $this->openId === $id ? null : $id;
        $this->quotes = [];
        $this->validUntil = now()->addDays(14)->toDateString();

        if ($this->openId) {
            $rfq = Rfq::with('items')->find($id);
            foreach ($rfq->items as $item) {
                $this->quotes[$item->id] = (float) ($item->quoted_price ?? $item->target_price ?? 0);
            }
            if ($rfq->status === 'submitted') {
                $rfq->update(['status' => 'under_review']);
            }
        }
    }

    public function saveQuote(int $id, RfqService $service): void
    {
        $this->validate([
            'quotes.*' => 'required|numeric|min:0',
            'validUntil' => 'required|date|after:today',
        ]);
        $rfq = Rfq::with('items')->findOrFail($id);
        $service->quote($rfq, $this->quotes, $this->validUntil);
        session()->flash('status', "Quote saved for {$rfq->rfq_number}.");
    }

    public function decide(int $id, int $level, bool $approved, RfqService $service): void
    {
        $rfq = Rfq::with('approvals')->findOrFail($id);
        $service->decide($rfq, $level, auth()->user(), $approved, $this->decisionComment ?: null);
        $this->decisionComment = '';
        session()->flash('status', 'Approval decision recorded.');
    }

    public function render()
    {
        $rfqs = Rfq::with('user', 'items', 'approvals')->latest()->paginate(10);

        return view('livewire.admin.rfqs', ['rfqs' => $rfqs]);
    }
}

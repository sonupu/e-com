<?php

namespace App\Services;

use App\Contracts\NotificationChannel;
use App\Models\AuditLog;
use App\Models\Rfq;
use App\Models\RfqApproval;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RfqService
{
    public function __construct(private readonly NotificationChannel $notifier) {}

    /**
     * Create an RFQ from a set of line items.
     *
     * @param  array<int,array{product_id?:int,name:string,quantity:int,target_price?:float}>  $items
     */
    public function create(User $user, array $items, ?string $notes = null): Rfq
    {
        return DB::transaction(function () use ($user, $items, $notes) {
            $rfq = Rfq::create([
                'rfq_number' => 'RFQ-'.now()->format('ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'status' => 'submitted',
                'approval_status' => 'pending',
                'notes' => $notes,
            ]);

            foreach ($items as $item) {
                $rfq->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'name' => $item['name'],
                    'quantity' => max(1, (int) $item['quantity']),
                    'target_price' => $item['target_price'] ?? null,
                ]);
            }

            // Seed a two-level approval chain (e.g. Sales -> Manager).
            foreach ([1, 2] as $level) {
                RfqApproval::create([
                    'rfq_id' => $rfq->id,
                    'level' => $level,
                    'status' => 'pending',
                ]);
            }

            AuditLog::record('rfq.created', $rfq, ['items' => count($items)]);

            return $rfq;
        });
    }

    /** Admin quotes per-line prices and sets validity. */
    public function quote(Rfq $rfq, array $quotedPrices, ?string $validUntil = null): Rfq
    {
        DB::transaction(function () use ($rfq, $quotedPrices, $validUntil) {
            $total = 0.0;
            foreach ($rfq->items as $item) {
                $price = (float) ($quotedPrices[$item->id] ?? $item->quoted_price ?? 0);
                $item->update(['quoted_price' => $price]);
                $total += $price * $item->quantity;
            }
            $rfq->update([
                'status' => 'quoted',
                'quoted_total' => round($total, 2),
                'valid_until' => $validUntil,
                'quoted_at' => now(),
            ]);
        });

        AuditLog::record('rfq.quoted', $rfq, ['total' => $rfq->quoted_total]);
        $this->notifier->send($rfq->user->phone ?? $rfq->user->email, 'rfq_quoted', [
            'rfq' => $rfq->rfq_number,
            'total' => $rfq->quoted_total,
        ]);

        return $rfq;
    }

    /** Record an approval decision at a given level; advance overall status. */
    public function decide(Rfq $rfq, int $level, User $approver, bool $approved, ?string $comment = null): Rfq
    {
        $approval = $rfq->approvals()->where('level', $level)->firstOrFail();
        $approval->update([
            'approver_id' => $approver->id,
            'status' => $approved ? 'approved' : 'rejected',
            'comment' => $comment,
            'acted_at' => now(),
        ]);

        $rfq->refresh()->load('approvals');

        if ($rfq->approvals->contains('status', 'rejected')) {
            $rfq->update(['approval_status' => 'rejected', 'status' => 'rejected']);
        } elseif ($rfq->approvals->every(fn ($a) => $a->status === 'approved')) {
            $rfq->update(['approval_status' => 'approved', 'status' => 'approved']);
        }

        AuditLog::record('rfq.decision', $rfq, ['level' => $level, 'approved' => $approved]);

        return $rfq;
    }
}

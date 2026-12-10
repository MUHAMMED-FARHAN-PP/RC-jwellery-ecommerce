<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollaboratorCommission extends Model
{
    protected $fillable = [
        'collaborator_id',
        'area_id',
        'jewellery_order_id',
        'old_gold_evaluation_id',
        'transaction_type',
        'reference_number',
        'gross_amount',
        'commission_percent',
        'commission_amount',
        'status',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'commission_percent' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'collaborator_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(KeralaArea::class, 'area_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(JewelleryOrder::class, 'jewellery_order_id');
    }

    public function oldGoldEvaluation(): BelongsTo
    {
        return $this->belongsTo(OldGoldEvaluation::class, 'old_gold_evaluation_id');
    }
}

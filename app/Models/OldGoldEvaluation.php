<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldGoldEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'collaborator_id',
        'evaluation_number',
        'customer_name',
        'customer_mobile',
        'item_description',
        'gross_weight',
        'stone_wax_deduction',
        'net_melting_weight',
        'touch_purity',
        'melting_loss_percent',
        'fine_gold_grams',
        'applied_buying_rate',
        'total_exchange_value',
        'cash_payout_value',
        'exchange_type',
        'status',
        'admin_notes',
    ];

    public function collaborator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'collaborator_id');
    }

    protected function casts(): array
    {
        return [
            'gross_weight' => 'decimal:3',
            'stone_wax_deduction' => 'decimal:3',
            'net_melting_weight' => 'decimal:3',
            'touch_purity' => 'decimal:2',
            'melting_loss_percent' => 'decimal:2',
            'fine_gold_grams' => 'decimal:3',
            'applied_buying_rate' => 'decimal:2',
            'total_exchange_value' => 'decimal:2',
            'cash_payout_value' => 'decimal:2',
        ];
    }
}

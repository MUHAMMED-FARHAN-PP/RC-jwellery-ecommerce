<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JewelleryOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'jewellery_order_id',
        'jewellery_item_id',
        'item_name',
        'sku',
        'metal_type',
        'purity',
        'gross_weight',
        'stone_weight',
        'net_gold_weight',
        'rate_per_gram_applied',
        'gold_amount',
        'making_charge_type',
        'making_charge_rate',
        'making_charge_amount',
        'stone_amount',
        'subtotal_amount',
        'tax_amount',
        'total_amount',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'gross_weight' => 'decimal:3',
            'stone_weight' => 'decimal:3',
            'net_gold_weight' => 'decimal:3',
            'rate_per_gram_applied' => 'decimal:2',
            'gold_amount' => 'decimal:2',
            'making_charge_rate' => 'decimal:2',
            'making_charge_amount' => 'decimal:2',
            'stone_amount' => 'decimal:2',
            'subtotal_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(JewelleryOrder::class, 'jewellery_order_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(JewelleryItem::class, 'jewellery_item_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JewelleryInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'jewellery_item_id',
        'collaborator_id',
        'name',
        'phone',
        'email',
        'inquiry_type',
        'desired_weight',
        'preferred_purity',
        'message',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'desired_weight' => 'decimal:3',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(JewelleryItem::class, 'jewellery_item_id');
    }

    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'collaborator_id');
    }
}

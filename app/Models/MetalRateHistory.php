<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MetalRateHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'metal_rate_id',
        'metal',
        'purity',
        'old_rate',
        'new_rate',
        'changed_by',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_rate' => 'decimal:2',
            'new_rate' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function metalRate(): BelongsTo
    {
        return $this->belongsTo(MetalRate::class);
    }

    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

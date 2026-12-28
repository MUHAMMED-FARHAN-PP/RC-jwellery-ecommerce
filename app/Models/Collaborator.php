<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collaborator extends Model
{
    protected $fillable = [
        'user_id',
        'area_id',
        'shop_name',
        'phone',
        'whatsapp_number',
        'upi_id',
        'upi_qr',
        'address',
        'latitude',
        'longitude',
        'service_radius_km',
        'commission_percent',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'service_radius_km' => 'float',
            'commission_percent' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(KeralaArea::class, 'area_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(JewelleryItem::class, 'collaborator_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(JewelleryOrder::class, 'collaborator_id');
    }

    public function oldGoldEvaluations(): HasMany
    {
        return $this->hasMany(OldGoldEvaluation::class, 'collaborator_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(CollaboratorCommission::class, 'collaborator_id');
    }

    public function getUpiQrUrlAttribute(): ?string
    {
        if (empty($this->upi_qr)) {
            return null;
        }
        if (str_starts_with($this->upi_qr, 'http')) {
            return $this->upi_qr;
        }
        if (str_starts_with($this->upi_qr, 'uploads/')) {
            return asset($this->upi_qr);
        }

        return route('jewellery.shop_qr', $this);
    }
}

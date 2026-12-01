<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JewelleryCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category_type',
        'is_touch_base',
        'touch_value',
        'touch_label',
        'description',
        'image',
        'icon',
        'making_charge_type',
        'making_charge_value',
        'min_making_charge',
        'benchmark_weight',
        'min_weight',
        'max_weight',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_touch_base' => 'boolean',
            'touch_value' => 'decimal:2',
            'making_charge_value' => 'decimal:2',
            'min_making_charge' => 'decimal:2',
            'benchmark_weight' => 'decimal:3',
            'min_weight' => 'decimal:3',
            'max_weight' => 'decimal:3',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(JewelleryItem::class);
    }

    public function touchItems(): HasMany
    {
        return $this->hasMany(JewelleryItem::class, 'touch_category_id');
    }

    public function activeItems(): HasMany
    {
        return $this->hasMany(JewelleryItem::class)->where('is_available', true);
    }

    /**
     * Scope for storefront customer item categories (Rings, Necklaces, Bangles, etc.)
     */
    public function scopeItemCategories($query)
    {
        return $query->where('category_type', 'item')->where('is_touch_base', false);
    }

    /**
     * Scope for admin touch base categories (Touch 92 to Touch 105)
     */
    public function scopeTouchCategories($query)
    {
        return $query->where(function ($q) {
            $q->where('category_type', 'touch')->orWhere('is_touch_base', true);
        });
    }

    public function isTouchBase(): bool
    {
        return $this->category_type === 'touch' || $this->is_touch_base;
    }

    /**
     * Human readable making charge label (e.g. "12% of Gold Rate" or "₹550 / gram")
     */
    public function getMakingChargeLabelAttribute(): string
    {
        if ($this->making_charge_type === 'per_gram') {
            return '₹' . number_format($this->making_charge_value, 0) . ' / g';
        } elseif ($this->making_charge_type === 'flat') {
            return '₹' . number_format($this->making_charge_value, 0) . ' Flat';
        }

        return rtrim(rtrim(number_format($this->making_charge_value, 2), '0'), '.') . '% Making Charge';
    }

    /**
     * Touch benchmark label (e.g. "Touch 92" or "Touch 105")
     */
    public function getEffectiveTouchLabelAttribute(): string
    {
        return $this->touch_label ?: ('Touch ' . rtrim(rtrim(number_format($this->touch_value, 1), '0'), '.'));
    }
}

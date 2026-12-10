<?php

namespace App\Models;

use App\Services\JewelleryPriceCalculator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JewelleryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'jewellery_category_id',
        'touch_category_id',
        'collaborator_id',
        'name',
        'slug',
        'sku',
        'metal_type',
        'purity',
        'touch_value',
        'gross_weight',
        'stone_weight',
        'net_gold_weight',
        'making_charge_type',
        'making_charge_value',
        'stone_price',
        'stone_description',
        'hallmark_certified',
        'huid_code',
        'gender',
        'occasion',
        'size',
        'description',
        'primary_image',
        'gallery_images',
        'stock_quantity',
        'is_available',
        'is_featured',
        'is_trending',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'gross_weight' => 'decimal:3',
            'stone_weight' => 'decimal:3',
            'net_gold_weight' => 'decimal:3',
            'touch_value' => 'decimal:2',
            'making_charge_value' => 'decimal:2',
            'stone_price' => 'decimal:2',
            'hallmark_certified' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'gallery_images' => 'array',
            'stock_quantity' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JewelleryCategory::class, 'jewellery_category_id');
    }

    public function touchCategory(): BelongsTo
    {
        return $this->belongsTo(JewelleryCategory::class, 'touch_category_id');
    }

    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'collaborator_id');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(JewelleryInquiry::class);
    }

    /**
     * Get real-time transparent price calculation.
     */
    public function getPriceBreakdownAttribute(): array
    {
        return JewelleryPriceCalculator::calculateItemPrice($this);
    }

    /**
     * Get total calculated price attribute.
     */
    public function getCalculatedPriceAttribute(): float
    {
        return $this->price_breakdown['final_price'];
    }

    /**
     * Get formatted calculated price attribute.
     */
    public function getFormattedPriceAttribute(): string
    {
        return $this->price_breakdown['formatted_final_price'];
    }

    /**
     * Check if product is in stock.
     */
    public function inStock(): bool
    {
        return $this->is_available && $this->stock_quantity > 0;
    }

    /**
     * Effective touch value for this item (or inherited from touch category)
     */
    public function getEffectiveTouchAttribute(): float
    {
        return $this->touch_value 
            ? (float) $this->touch_value 
            : (float) ($this->touchCategory?->touch_value ?? $this->category?->touch_value ?? 92.00);
    }

    /**
     * Effective touch label
     */
    public function getEffectiveTouchLabelAttribute(): string
    {
        return 'Touch ' . rtrim(rtrim(number_format($this->effective_touch, 1), '0'), '.');
    }

    /**
     * Effective making charge label for this item.
     */
    public function getEffectiveMakingChargeLabelAttribute(): string
    {
        $type = $this->making_charge_type 
            ?: ($this->touchCategory?->making_charge_type ?? $this->category?->making_charge_type ?? 'percentage');
        $val = $this->making_charge_value !== null 
            ? $this->making_charge_value 
            : ($this->touchCategory?->making_charge_value ?? $this->category?->making_charge_value ?? 12.00);

        if ($type === 'per_gram') {
            return '₹' . number_format($val, 0) . ' / g';
        } elseif ($type === 'flat') {
            return '₹' . number_format($val, 0) . ' Flat';
        }

        return rtrim(rtrim(number_format($val, 2), '0'), '.') . '%';
    }

    /**
     * Primary image URL helper.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->primary_image && file_exists(public_path($this->primary_image))) {
            return asset($this->primary_image);
        }

        // Return beautiful luxury placeholder based on category
        return match ($this->category?->slug) {
            'rings' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=800&q=80',
            'necklaces' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80',
            'earrings' => 'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=800&q=80',
            'bangles' => 'https://images.unsplash.com/photo-1611591475870-8b65675f923b?auto=format&fit=crop&w=800&q=80',
            'chains' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=800&q=80',
            'pendants' => 'https://images.unsplash.com/photo-1602751584552-8ba73aad10e1?auto=format&fit=crop&w=800&q=80',
            'gold-coins' => 'https://images.unsplash.com/photo-1610375461246-83df859d849d?auto=format&fit=crop&w=800&q=80',
            default => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=800&q=80',
        };
    }
}

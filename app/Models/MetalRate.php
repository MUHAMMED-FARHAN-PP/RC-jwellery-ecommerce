<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class MetalRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'metal',
        'purity',
        'name',
        'rate_per_gram',
        'buying_rate_per_gram',
        'live_bullion_base_rate',
        'store_charge_value',
        'cash_cutting_rate',
        'old_gold_buying_rate',
        'currency',
        'currency_symbol',
        'is_active',
        'updated_by',
        'last_synced_at',
        'sync_source',
    ];

    protected function casts(): array
    {
        return [
            'rate_per_gram' => 'decimal:2',
            'buying_rate_per_gram' => 'decimal:2',
            'live_bullion_base_rate' => 'decimal:2',
            'store_charge_value' => 'decimal:2',
            'cash_cutting_rate' => 'decimal:2',
            'old_gold_buying_rate' => 'decimal:2',
            'is_active' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(MetalRateHistory::class)->orderByDesc('created_at');
    }

    /**
     * Get active rate per gram for a given metal and purity.
     */
    public static function getRate(string $metal = 'gold', string $purity = '22K'): float
    {
        return Cache::remember("metal_rate_{$metal}_{$purity}", 300, function () use ($metal, $purity) {
            $record = static::where('metal', strtolower($metal))
                ->where('purity', strtoupper($purity))
                ->where('is_active', true)
                ->first();

            if ($record) {
                return (float) $record->rate_per_gram;
            }

            return match (strtoupper($purity)) {
                '24K', '999' => 12458.00,
                '22K', '916' => 11420.00,
                '18K', '750' => 9344.00,
                '14K', '585' => 7267.00,
                'SILVER' => 105.00,
                default => 11420.00,
            };
        });
    }

    /**
     * Get 24K Cash Cutting spot rate (Buying: Cash-to-Gold)
     */
    public static function getCashCuttingRate24k(): float
    {
        return Cache::remember('metal_rate_24k_cash_cut', 300, function () {
            $record = static::where('metal', 'gold')->where('purity', '24K')->first();
            if ($record && $record->cash_cutting_rate > 0) {
                return (float) $record->cash_cutting_rate;
            }
            return 12500.00; // Benchmark spot cash cutting rate (₹12,500/g)
        });
    }

    /**
     * Get 24K Cash Cutting spot liquidation rate (Selling: Gold-to-Cash)
     */
    public static function getCashCuttingSellRate24k(): float
    {
        return Cache::remember('metal_rate_24k_cash_cut_sell', 300, function () {
            $saved = (float) Setting::get('cash_cutting_buying_rate_24k', '0');
            if ($saved > 0) {
                return $saved;
            }
            $record = static::where('metal', 'gold')->where('purity', '24K')->first();
            if ($record && $record->old_gold_buying_rate > 0) {
                return (float) $record->old_gold_buying_rate;
            }
            $spotBuy = static::getCashCuttingRate24k();
            return round($spotBuy - 50.00, 2); // Tight wholesale bullion spread (₹50/g)
        });
    }

    /**
     * Get Old Gold buying rate per gram (for 24K pure fine gold basis)
     */
    public static function getOldGoldBuyingRate24k(): float
    {
        return Cache::remember('metal_rate_old_gold_buying_24k', 300, function () {
            $record = static::where('metal', 'gold')->where('purity', '24K')->first();
            if ($record && $record->old_gold_buying_rate > 0) {
                return (float) $record->old_gold_buying_rate;
            }
            $base24k = static::getRate('gold', '24K');
            return round($base24k - 100.00, 2); // ₹100/g margin for refining & melt
        });
    }

    /**
     * Get Old Gold selling / resale rate per gram (24K fine gold basis)
     */
    public static function getOldGoldSellingRate24k(): float
    {
        return Cache::remember('metal_rate_old_gold_selling_24k', 300, function () {
            $saved = (float) Setting::get('old_gold_selling_rate_24k', '0');
            if ($saved > 0) {
                return $saved;
            }
            return round(static::getOldGoldBuyingRate24k() + 100.00, 2);
        });
    }

    /**
     * Get Kerala 22K 1 Pavan (8 grams) official rate
     */
    public static function getKeralaPavanRate22k(): float
    {
        return round(static::getRate('gold', '22K') * 8, 2);
    }

    /**
     * Clear caches when rate changes.
     */
    public static function clearRateCache(string $metal, string $purity): void
    {
        Cache::forget("metal_rate_{$metal}_{$purity}");
        Cache::forget("metal_buying_rate_{$metal}_{$purity}");
        Cache::forget('metal_rates_all_active');
        Cache::forget('metal_rate_24k_cash_cut');
        Cache::forget('metal_rate_24k_cash_cut_sell');
        Cache::forget('metal_rate_old_gold_buying_24k');
        Cache::forget('metal_rate_old_gold_selling_24k');
    }

    /**
     * Get active buying rate per gram for a given metal and purity.
     */
    public static function getBuyingRate(string $metal = 'gold', string $purity = '22K'): float
    {
        return Cache::remember("metal_buying_rate_{$metal}_{$purity}", 300, function () use ($metal, $purity) {
            $record = static::where('metal', strtolower($metal))
                ->where('purity', strtoupper($purity))
                ->where('is_active', true)
                ->first();

            if ($record && (float) $record->buying_rate_per_gram > 0) {
                return (float) $record->buying_rate_per_gram;
            }

            if (strtoupper($purity) === '24K') {
                return static::getOldGoldBuyingRate24k();
            }

            $sell = static::getRate($metal, $purity);
            $factor = strtolower($metal) === 'silver' ? 0.95 : 0.98;

            return round($sell * $factor, 2);
        });
    }

    /**
     * Get all active rates list.
     */
    public static function getAllActive()
    {
        return Cache::remember('metal_rates_all_active', 300, function () {
            return static::where('is_active', true)->orderBy('id')->get();
        });
    }
}

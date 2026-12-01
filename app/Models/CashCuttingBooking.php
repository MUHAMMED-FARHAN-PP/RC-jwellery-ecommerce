<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashCuttingBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'trade_type', // 'buy' (Cash-to-Gold) or 'sell' (Gold-to-Cash)
        'user_id',
        'customer_name',
        'customer_mobile',
        'customer_pan',
        'address',
        'gold_weight_grams',
        'board_rate_24k',
        'cash_cut_rate_24k',
        'cost_price_per_gram',
        'payout_rate_24k',
        'cash_discount_per_gram',
        'total_amount_at_board_rate',
        'total_discount',
        'net_payable_amount',
        'profit_loss_amount',
        'profit_loss_percent',
        'advance_paid',
        'balance_due',
        'payment_method',
        'upi_transaction_id',
        'upi_id',
        'payment_status',
        'verified_by',
        'verified_at',
        'delivery_preference',
        'booking_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gold_weight_grams' => 'decimal:3',
            'board_rate_24k' => 'decimal:2',
            'cash_cut_rate_24k' => 'decimal:2',
            'cost_price_per_gram' => 'decimal:2',
            'payout_rate_24k' => 'decimal:2',
            'cash_discount_per_gram' => 'decimal:2',
            'total_amount_at_board_rate' => 'decimal:2',
            'total_discount' => 'decimal:2',
            'net_payable_amount' => 'decimal:2',
            'profit_loss_amount' => 'decimal:2',
            'profit_loss_percent' => 'decimal:2',
            'advance_paid' => 'decimal:2',
            'balance_due' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isBuy(): bool
    {
        return ($this->trade_type ?? 'buy') === 'buy';
    }

    public function isSell(): bool
    {
        return ($this->trade_type ?? 'buy') === 'sell';
    }

    /**
     * Compute current real-time Profit / Loss against today's live bullion market rate.
     */
    public function calculateCurrentPnL(float $currentSpotRate): array
    {
        $weight = (float) $this->gold_weight_grams;

        if ($this->isSell()) {
            // Realized Profit / Loss on Sale
            $pnlAmount = (float) ($this->profit_loss_amount ?? 0);
            $pnlPercent = (float) ($this->profit_loss_percent ?? 0);
            return [
                'type' => 'realized',
                'pnl_amount' => $pnlAmount,
                'pnl_percent' => $pnlPercent,
                'is_profit' => $pnlAmount >= 0,
                'current_value' => (float) $this->net_payable_amount,
                'bought_at_value' => (float) (($this->cost_price_per_gram ?? $this->cash_cut_rate_24k) * $weight),
                'payout_amount' => (float) $this->net_payable_amount,
            ];
        }

        // For Buy Trades: Real-time Unrealized Profit / Loss
        $boughtAtRate = (float) ($this->cash_cut_rate_24k > 0 ? $this->cash_cut_rate_24k : $this->board_rate_24k);
        $totalCost = (float) $this->net_payable_amount;
        $currentValue = round($weight * $currentSpotRate, 2);
        $pnlAmount = round($currentValue - $totalCost, 2);
        $pnlPercent = $totalCost > 0 ? round(($pnlAmount / $totalCost) * 100, 2) : 0.00;

        return [
            'type' => 'unrealized',
            'pnl_amount' => $pnlAmount,
            'pnl_percent' => $pnlPercent,
            'is_profit' => $pnlAmount >= 0,
            'current_value' => $currentValue,
            'bought_at_value' => $totalCost,
            'current_rate' => $currentSpotRate,
            'bought_at_rate' => $boughtAtRate,
        ];
    }
}

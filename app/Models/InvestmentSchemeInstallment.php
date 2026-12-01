<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestmentSchemeInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_investment_account_id',
        'installment_number',
        'amount',
        'gold_rate_on_date',
        'grams_credited',
        'payment_method',
        'payment_reference',
        'payment_date',
        'status',
        'verified_at',
        'verified_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gold_rate_on_date' => 'decimal:2',
            'grams_credited' => 'decimal:3',
            'installment_number' => 'integer',
            'payment_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(CustomerInvestmentAccount::class, 'customer_investment_account_id');
    }

    public function verifiedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

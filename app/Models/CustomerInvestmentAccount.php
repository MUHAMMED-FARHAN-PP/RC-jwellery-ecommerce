<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerInvestmentAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_number',
        'investment_scheme_id',
        'user_id',
        'customer_name',
        'mobile_number',
        'email',
        'aadhaar_number',
        'pan_number',
        'address',
        'city',
        'state',
        'pincode',
        'nominee_name',
        'nominee_relationship',
        'nominee_mobile',
        'nominee_id_card',
        'nominee_id_number',
        'bank_account_holder_name',
        'bank_name',
        'bank_account_number',
        'bank_ifsc_code',
        'bank_branch',
        'monthly_amount',
        'start_date',
        'maturity_date',
        'paid_installments_count',
        'total_amount_deposited',
        'total_gold_grams_accumulated',
        'status',
        'verification_status',
        'verified_at',
        'verified_by',
        'verified_amount',
        'rejection_reason',
        'first_payment_method',
        'first_payment_reference',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'monthly_amount' => 'decimal:2',
            'total_amount_deposited' => 'decimal:2',
            'total_gold_grams_accumulated' => 'decimal:3',
            'verified_amount' => 'decimal:2',
            'start_date' => 'date',
            'maturity_date' => 'date',
            'verified_at' => 'datetime',
            'paid_installments_count' => 'integer',
        ];
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(InvestmentScheme::class, 'investment_scheme_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isPendingVerification(): bool
    {
        return $this->verification_status === 'pending' || $this->status === 'pending_verification';
    }

    public function installments(): HasMany
    {
        return $this->hasMany(InvestmentSchemeInstallment::class)->orderBy('installment_number');
    }

    public function getFormattedTotalDepositedAttribute(): string
    {
        return '₹' . number_format($this->total_amount_deposited);
    }

    public function getFormattedMonthlyAmountAttribute(): string
    {
        return '₹' . number_format($this->monthly_amount);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvestmentScheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'duration_months',
        'bonus_months',
        'min_monthly_amount',
        'max_monthly_amount',
        'making_charge_discount_percent',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_months' => 'integer',
            'bonus_months' => 'integer',
            'min_monthly_amount' => 'decimal:2',
            'max_monthly_amount' => 'decimal:2',
            'making_charge_discount_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(CustomerInvestmentAccount::class);
    }
}

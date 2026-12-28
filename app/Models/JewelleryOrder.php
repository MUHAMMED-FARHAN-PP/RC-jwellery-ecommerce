<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JewelleryOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'collaborator_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'state',
        'pincode',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_proof',
        'order_status',
        'gold_rates_snapshot',
        'gold_total',
        'making_charge_total',
        'stone_total',
        'tax_percent',
        'tax_total',
        'grand_total',
        'advance_paid',
        'balance_due',
        'advance_due_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gold_rates_snapshot' => 'array',
            'gold_total' => 'decimal:2',
            'making_charge_total' => 'decimal:2',
            'stone_total' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'advance_paid' => 'decimal:2',
            'balance_due' => 'decimal:2',
            'advance_due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'collaborator_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(JewelleryOrderItem::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return '₹' . number_format($this->grand_total);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->order_status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
            'confirmed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'crafting' => 'bg-purple-100 text-purple-800 border-purple-300',
            'dispatched' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
            'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}

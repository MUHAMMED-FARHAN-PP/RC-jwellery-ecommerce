<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JewelleryInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'jewellery_item_id',
        'collaborator_id',
        'user_id',
        'name',
        'phone',
        'email',
        'inquiry_type',
        'preferred_reply_channel',
        'desired_weight',
        'preferred_purity',
        'message',
        'reference_image',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'desired_weight' => 'decimal:3',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(JewelleryItem::class, 'jewellery_item_id');
    }

    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'collaborator_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(InquiryMessage::class, 'jewellery_inquiry_id')->orderBy('created_at')->orderBy('id');
    }

    public function getReferenceImageUrlAttribute(): ?string
    {
        if (empty($this->reference_image)) {
            return null;
        }
        if (str_starts_with($this->reference_image, 'http')) {
            return $this->reference_image;
        }
        if (str_starts_with($this->reference_image, 'uploads/')) {
            return asset($this->reference_image);
        }

        if (auth()->check() && auth()->user()->isAdminOrCollaborator()) {
            return route('admin.inquiries.design_image', $this);
        }

        return route('jewellery.inquiries.design_image', $this);
    }
}

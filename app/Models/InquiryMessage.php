<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InquiryMessage extends Model
{
    protected $touches = ['inquiry'];

    protected $fillable = [
        'jewellery_inquiry_id',
        'sender_type',
        'sender_name',
        'message',
    ];

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(JewelleryInquiry::class, 'jewellery_inquiry_id');
    }
}

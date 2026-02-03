<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsumableRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'consumable_request_id',
        'consumable_item_id',
        'quantity_requested',
        'quantity_issued',
        'quantity_returned',
    ];

    public function getRemainingQuantityAttribute()
    {
        return $this->quantity_issued - $this->quantity_returned;
    }

    protected $casts = [
        'quantity_requested' => 'integer',
        'quantity_issued' => 'integer',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(ConsumableRequest::class, 'consumable_request_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ConsumableItem::class, 'consumable_item_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsumableStockHolding extends Model
{
    use HasFactory;

    protected $fillable = [
        'consumable_item_id',
        'department_id',
        'user_id',
        'quantity',
        'is_logistics',
    ];

    protected $casts = [
        'is_logistics' => 'boolean',
        'quantity' => 'integer',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(ConsumableItem::class, 'consumable_item_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for logistics warehouse holdings
     */
    public function scopeLogistics($query)
    {
        return $query->where('is_logistics', true);
    }

    /**
     * Scope for unit holdings (non-logistics)
     */
    public function scopeUnits($query)
    {
        return $query->where('is_logistics', false);
    }

    /**
     * Scope for a specific department
     */
    public function scopeForDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }
}

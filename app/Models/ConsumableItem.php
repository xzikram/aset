<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsumableItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'category',         // Legacy text field (keep for backward compatibility)
        'category_id',      // New foreign key
        'vendor_id',        // New foreign key
        'unit_id',          // New foreign key
        'unit_of_measure',  // Legacy text field (keep for backward compatibility)
        'current_stock',
        'min_stock_level',
        'location_id',
        'storage_location',
        'description',
        'image_path',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'current_stock' => 'integer',
        'min_stock_level' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function categoryRelation(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(ConsumableTransaction::class);
    }

    public function requestItems(): HasMany
    {
        return $this->hasMany(ConsumableRequestItem::class);
    }

    /**
     * Get the display name for category (prefers relation over text field)
     */
    public function getCategoryNameAttribute(): ?string
    {
        return $this->categoryRelation?->name ?? $this->category;
    }

    /**
     * Get the display name for unit (prefers relation over text field)
     */
    public function getUnitNameAttribute(): ?string
    {
        return $this->unit?->abbreviation ?? $this->unit_of_measure;
    }

    public function getBarcodeHtmlAttribute()
    {
        $generator = new \Picqer\Barcode\BarcodeGeneratorHTML();
        return $generator->getBarcode($this->code, $generator::TYPE_CODE_128, 2, 50);
    }
}

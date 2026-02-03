<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Picqer\Barcode\BarcodeGeneratorSVG;

class Asset extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\RecordsActivity;

    protected $fillable = [
        'asset_code',
        'name',
        'category_id',
        'location_id',
        'department_id', // Owner Unit
        'vendor_id',
        'brand',
        'model',
        'serial_number',
        'description',
        'specifications',
        'purchase_date',
        'purchase_price',
        'invoice_number',
        'warranty_start',
        'warranty_end',
        'status',
        'condition',
        'barcode_image',
        'notes',
        'criticality',
        'disposal_date',
        'disposal_reason',
        'disposal_note',
        'last_condition_log_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_start' => 'date',
        'warranty_end' => 'date',
        'disposal_date' => 'date',
        'purchase_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to only active assets.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the category of the asset.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the location of the asset.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the vendor of the asset.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Get the department that owns the asset.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the documents for the asset.
     */
    public function documents()
    {
        return $this->hasMany(AssetDocument::class);
    }

    /**
     * Get the calibrations for the asset.
     */
    public function calibrations()
    {
        return $this->hasMany(Calibration::class);
    }

    /**
     * Get the movements history.
     */
    public function movements()
    {
        return $this->hasMany(AssetMovement::class)->latest('moved_at');
    }

    public function conditionLogs()
    {
        return $this->hasMany(AssetConditionLog::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the borrowings for the asset.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function assetNotes()
    {
        return $this->hasMany(AssetNote::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the maintenances for the asset.
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    /**
     * Get Barcode HTML
     */
    public function getBarcodeHtmlAttribute()
    {
        $generator = new BarcodeGeneratorHTML();
        return $generator->getBarcode($this->asset_code, $generator::TYPE_CODE_128, 2, 50);
    }

    public function getBarcodeBase64Attribute()
    {
        $generator = new BarcodeGeneratorSVG();
        return base64_encode($generator->getBarcode($this->asset_code, $generator::TYPE_CODE_128));
    }
}

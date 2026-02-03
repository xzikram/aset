<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'code',
        'type',
        'parent_id',
        'department_id',
        'description',
        'is_active',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Location types
     */
    public const TYPE_BUILDING = 'building';
    public const TYPE_FLOOR = 'floor';
    public const TYPE_ROOM = 'room';
    public const TYPE_AREA = 'area';

    /**
     * Get the parent location.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'parent_id');
    }

    /**
     * Get the child locations.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Location::class, 'parent_id');
    }

    /**
     * Get the assets in this location.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    /**
     * Scope to only active locations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to only root locations (buildings).
     */
    public function scopeBuildings($query)
    {
        return $query->where('type', self::TYPE_BUILDING);
    }

    /**
     * Scope to only floors.
     */
    public function scopeFloors($query)
    {
        return $query->where('type', self::TYPE_FLOOR);
    }

    /**
     * Scope to only rooms.
     */
    public function scopeRooms($query)
    {
        return $query->where('type', self::TYPE_ROOM);
    }

    /**
     * Get type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_BUILDING => 'Building',
            self::TYPE_FLOOR => 'Floor',
            self::TYPE_ROOM => 'Room',
            self::TYPE_AREA => 'Area',
            default => 'Unknown',
        };
    }

    /**
     * Get full path (Building > Floor > Room).
     */
    public function getFullPathAttribute(): string
    {
        $path = [$this->name];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }

        return implode(' > ', $path);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Role constants for easy reference
     */
    public const SUPER_ADMIN = 'super-admin';
    public const ASSET_ADMIN = 'asset-admin';
    public const TECHNICIAN = 'technician';
    public const UNIT_HEAD = 'unit-head';
    public const AUDITOR = 'auditor';
    public const LOGISTICS = 'logistics';
    public const SEKDIR = 'sekdir';
    public const USER = 'user'; // Standard Approved User
    public const PENDING = 'pending'; // New Registration

    /**
     * Get the users that belong to this role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the permissions that belong to this role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permission')
            ->withTimestamps();
    }

    /**
     * Check if role has a specific permission.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return $this->permissions->contains('slug', $permissionSlug);
    }

    /**
     * Check if role has any of the given permissions.
     */
    public function hasAnyPermission(array $permissionSlugs): bool
    {
        return $this->permissions->whereIn('slug', $permissionSlugs)->isNotEmpty();
    }

    /**
     * Assign a permission to this role.
     */
    public function givePermission(Permission $permission): void
    {
        $this->permissions()->syncWithoutDetaching($permission);
    }

    /**
     * Remove a permission from this role.
     */
    public function revokePermission(Permission $permission): void
    {
        $this->permissions()->detach($permission);
    }

    /**
     * Check if this is a super admin role.
     */
    public function isSuperAdmin(): bool
    {
        return $this->slug === self::SUPER_ADMIN;
    }

    /**
     * Check if this is an auditor role (read-only).
     */
    public function isAuditor(): bool
    {
        return $this->slug === self::AUDITOR;
    }
}

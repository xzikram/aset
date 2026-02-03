<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Department;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, \App\Traits\RecordsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'employee_id',
        'department_id',
        'phone',
        'phone',
        'is_active',
        'profile_photo_path',
        'signature_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the role that belongs to the user.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $roleSlug): bool
    {
        return $this->role && $this->role->slug === $roleSlug;
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roleSlugs): bool
    {
        return $this->role && in_array($this->role->slug, $roleSlugs);
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        // Super admin has all permissions
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Cache for 60 minutes. Key includes user ID and permission.
        return \Illuminate\Support\Facades\Cache::remember("user.{$this->id}.perm.{$permissionSlug}", 3600, function () use ($permissionSlug) {
            return $this->role && $this->role->hasPermission($permissionSlug);
        });
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissionSlugs): bool
    {
        // Super admin has all permissions
        if ($this->isSuperAdmin()) {
            return true;
        }

        $key = "user.{$this->id}.perm.any." . md5(implode(',', $permissionSlugs));
        return \Illuminate\Support\Facades\Cache::remember($key, 3600, function () use ($permissionSlugs) {
            return $this->role && $this->role->hasAnyPermission($permissionSlugs);
        });
    }

    /**
     * Check if user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role && $this->role->isSuperAdmin();
    }

    /**
     * Check if user is an auditor (read-only).
     */
    public function isAuditor(): bool
    {
        return $this->role && $this->role->isAuditor();
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include users with a specific role.
     */
    public function scopeWithRole($query, string $roleSlug)
    {
        return $query->whereHas('role', function ($q) use ($roleSlug) {
            $q->where('slug', $roleSlug);
        });
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get all login histories for this user.
     */
    public function loginHistories()
    {
        return $this->hasMany(LoginHistory::class)->latest('logged_in_at');
    }

    /**
     * Get active sessions for this user.
     */
    public function activeSessions()
    {
        return $this->hasMany(LoginHistory::class)->where('is_active', true);
    }

    /**
     * Invalidate all other sessions except current.
     */
    public function invalidateOtherSessions(string $currentSessionId, string $deviceType = 'web'): int
    {
        $sessions = $this->activeSessions()
            ->where('session_id', '!=', $currentSessionId)
            ->where('device_type', $deviceType)
            ->get();

        $count = 0;
        foreach ($sessions as $session) {
            // Delete from sessions table
            \DB::table('sessions')->where('id', $session->session_id)->delete();

            // Mark as inactive
            $session->update([
                'is_active' => false,
                'logged_out_at' => now(),
                'logout_reason' => 'new_device',
            ]);

            // Create notification
            Notification::create([
                'user_id' => $this->id,
                'title' => 'Session Ended',
                'message' => 'Your session was ended because your account logged in on another device.',
                'type' => 'security',
                'action_url' => route('login'),
            ]);

            $count++;
        }

        return $count;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginHistory extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'device_type',
        'device_name',
        'ip_address',
        'user_agent',
        'is_active',
        'logged_in_at',
        'logged_out_at',
        'logout_reason',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'logged_in_at' => 'datetime',
        'logged_out_at' => 'datetime',
    ];

    /**
     * Get the user that owns this login history.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Parse user agent to get device info.
     */
    public function getDeviceInfoAttribute(): string
    {
        $ua = $this->user_agent;
        if (!$ua)
            return 'Unknown Device';

        // Simple detection
        if (str_contains($ua, 'Mobile') || str_contains($ua, 'Android')) {
            return 'Mobile Device';
        }
        if (str_contains($ua, 'Windows')) {
            return 'Windows PC';
        }
        if (str_contains($ua, 'Macintosh')) {
            return 'Mac';
        }
        if (str_contains($ua, 'Linux')) {
            return 'Linux';
        }
        return 'Desktop';
    }

    /**
     * Get browser info from user agent.
     */
    public function getBrowserAttribute(): string
    {
        $ua = $this->user_agent;
        if (!$ua)
            return 'Unknown';

        if (str_contains($ua, 'Chrome'))
            return 'Chrome';
        if (str_contains($ua, 'Firefox'))
            return 'Firefox';
        if (str_contains($ua, 'Safari'))
            return 'Safari';
        if (str_contains($ua, 'Edge'))
            return 'Edge';
        return 'Other';
    }

    /**
     * Scope for active sessions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific device type.
     */
    public function scopeDeviceType($query, string $type)
    {
        return $query->where('device_type', $type);
    }
}

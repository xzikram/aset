<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmPlan extends Model
{
    protected $fillable = [
        'title',
        'frequency_days',
        'location_scope_type',
        'location_scope_id',
        'asset_category_id',
        'department_id',
        'assigned_user_id',
        'is_active',
        'start_date',
        'next_run_date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'date',
        'next_run_date' => 'date',
    ];

    public function checklists()
    {
        return $this->hasMany(PmChecklist::class)->orderBy('order');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Scopes helpers
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

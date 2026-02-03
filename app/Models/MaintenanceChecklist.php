<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceChecklist extends Model
{
    protected $fillable = [
        'maintenance_id',
        'task_description',
        'is_checked',
        'status',
        'notes',
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }
}

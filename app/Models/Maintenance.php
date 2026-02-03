<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    use \App\Traits\RecordsActivity;

    protected $fillable = [
        'asset_id',
        'type',
        'is_scheduled',
        'scheduled_date',
        'performed_date',
        'next_maintenance_date',
        'title',
        'description',
        'action_taken',
        'findings',
        'cost',
        'technician_id',
        'external_technician',
        'status',
        'result',
        'document_path',
        'created_by',
        'signed_off_by',
        'signed_off_at',
        'pm_plan_id',
        'reference_batch_id',
        'approving_department_id',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'performed_date' => 'date',
        'next_maintenance_date' => 'date',
        'is_scheduled' => 'boolean',
        'cost' => 'decimal:2',
        'signed_off_at' => 'datetime',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_off_by');
    }

    public function pmPlan(): BelongsTo
    {
        return $this->belongsTo(PmPlan::class);
    }

    public function approvingDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'approving_department_id');
    }

    public function checklists()
    {
        return $this->hasMany(MaintenanceChecklist::class);
    }
}

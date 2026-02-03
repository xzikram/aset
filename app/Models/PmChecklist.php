<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PmChecklist extends Model
{
    protected $fillable = [
        'pm_plan_id',
        'task_description',
        'is_required',
        'order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(PmPlan::class, 'pm_plan_id');
    }
}

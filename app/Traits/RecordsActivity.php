<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait RecordsActivity
{
    /**
     * Boot the trait.
     */
    protected static function bootRecordsActivity()
    {
        foreach (static::getRecordEvents() as $event) {
            static::$event(function (Model $model) use ($event) {
                $model->recordActivity($event);
            });
        }
    }

    /**
     * Get events to record.
     */
    protected static function getRecordEvents()
    {
        return ['created', 'updated', 'deleted'];
    }

    /**
     * Record activity.
     */
    /**
     * Record activity.
     */
    public function recordActivity($event)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name ?? 'System',
            'action' => $event,
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'old_values' => $event === 'updated' ? json_encode($this->getOriginal()) : null,
            'new_values' => json_encode($this->getAttributes()),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
        ]);
    }
}

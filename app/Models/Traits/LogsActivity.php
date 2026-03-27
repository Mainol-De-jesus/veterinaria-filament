<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        // ✔ Después de crear (ya existe PK)
        static::created(function ($model) {
            $model->logActivity('created');
        });

        // ✔ Después de actualizar
        static::updated(function ($model) {
            $model->logActivity('updated', $model->getChanges());
        });

        // ✔ Después de eliminar (soft delete incluido)
        static::deleted(function ($model) {
            $model->logActivity('deleted');
        });
    }

    protected function logActivity(string $action, ?array $changes = null): void
    {
        ActivityLog::create([
            'model_type' => get_class($this),

            // ✔ Compatible con cualquier PK personalizada
            'model_id'   => $this->getKey(),

            'action'     => $action,
            'changes'    => $changes,
            'user_id'    => Auth::id(),
        ]);
    }
}


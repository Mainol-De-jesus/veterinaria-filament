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
        if ($changes !== null) {
            $changes = array_filter(
                $changes,
                fn ($value, $field): bool => ! preg_match('/password|token|secret/i', (string) $field),
                ARRAY_FILTER_USE_BOTH,
            );
        }

        ActivityLog::create([
            'model_type' => get_class($this),
            'model_id'   => $this->getKey(),
            'action'     => $action,
            'changes'    => $changes,
            'user_id'    => Auth::id(),
        ]);
    }
}


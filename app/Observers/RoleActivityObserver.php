<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Spatie\Permission\Models\Role;

class RoleActivityObserver
{
    public function created(Role $role): void
    {
        $this->log($role, 'created');
    }

    public function updated(Role $role): void
    {
        $this->log($role, 'updated', $role->getChanges());
    }

    public function deleted(Role $role): void
    {
        $this->log($role, 'deleted');
    }

    private function log(Role $role, string $action, ?array $changes = null): void
    {
        ActivityLog::create([
            'model_type' => $role::class,
            'model_id' => $role->getKey(),
            'action' => $action,
            'changes' => $changes,
            'user_id' => auth()->id(),
        ]);
    }
}

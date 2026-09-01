<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

trait SoftDeletesAudit
{
    use SoftDeletes;

    protected static function bootSoftDeletesAudit()
    {
        static::deleting(function ($model) {
            if (! $model->isForceDeleting() && Auth::check()) {
                $model->deleted_by = Auth::id();
                $model->saveQuietly();
            }
        });
    }
}

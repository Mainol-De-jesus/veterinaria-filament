<?php

namespace App\Models\Traits;

trait Auditable
{
    use Blameable, SoftDeletesAudit, LogsActivity;
}

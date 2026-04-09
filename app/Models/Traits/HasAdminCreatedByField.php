<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Support\Facades\Auth;

trait HasAdminCreatedByField
{
    protected static function bootHasAdminCreatedByField(): void
    {
        static::creating(function ($model) {
            if (isset($model->admin_created_by) && empty($model->admin_created_by)) {
                $model->admin_created_by = Auth::id();
            }
        });
    }
}

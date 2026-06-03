<?php

namespace App\Traits;

trait Auditable
{
    public static function bootAuditable()
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                if (!$model->isDirty('created_by')) {
                    $model->created_by = auth()->id();
                }
                if (!$model->isDirty('updated_by')) {
                    $model->updated_by = auth()->id();
                }
            }
        });

        static::updating(function ($model) {
            if (auth()->check() && !$model->isDirty('updated_by')) {
                $model->updated_by = auth()->id();
            }
        });
    }
}

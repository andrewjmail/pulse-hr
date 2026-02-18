<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    /**
     * Boot the trait.
     */
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $sourceField = $model->slugSource ?? 'name';
                $sourceValue = $model->getAttribute($sourceField);
                $model->slug = Str::slug($sourceValue);
            }
        });
    }
}

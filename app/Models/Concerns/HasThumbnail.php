<?php

namespace App\Models\Concerns;

use App\Support\Thumbnail;

/**
 * Mantiene la miniatura al día cuando cambia o se borra la imagen del modelo.
 * El modelo debe definir la propiedad $thumbnailField.
 */
trait HasThumbnail
{
    protected static function bootHasThumbnail(): void
    {
        static::saved(function ($model) {
            $field = $model->thumbnailField;

            if (! $model->wasRecentlyCreated && ! $model->wasChanged($field)) {
                return;
            }

            $old = $model->getOriginal($field);
            if ($old !== $model->{$field}) {
                Thumbnail::delete($old);
            }

            if ($model->{$field}) {
                Thumbnail::make($model->{$field});
            }
        });

        static::deleted(fn ($model) => Thumbnail::delete($model->{$model->thumbnailField}));
    }
}

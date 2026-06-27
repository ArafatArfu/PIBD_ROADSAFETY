<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

trait HasPublicId
{
    protected static function bootHasPublicId(): void
    {
        static::created(function (Model $model): void {
            if (! empty($model->unique_id)) {
                return;
            }

            $uniqueId = $model->publicIdPrefix()
                . str_pad(
                    (string) $model->getKey(),
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            $model->forceFill([
                'unique_id' => $uniqueId,
            ])->saveQuietly();
        });
    }

    abstract protected function publicIdPrefix(): string;
}
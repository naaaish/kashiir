<?php

namespace App\Models\Concerns;

trait GeneratesKode
{
    protected static function bootGeneratesKode(): void
    {
        static::creating(function ($model) {
            if (empty($model->getKey())) {
                $model->{$model->getKeyName()} = static::buatKode();
            }
        });
    }

    protected static function buatKode(): string
    {
        $prefix = static::$kodePrefix;
        $pad = property_exists(static::class, 'kodePad') ? static::$kodePad : 0;

        $terakhir = static::query()
            ->lockForUpdate()
            ->where('id', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTRING(id, ?) AS UNSIGNED) DESC', [strlen($prefix) + 1])
            ->value('id');

        $urutan = $terakhir ? ((int) substr($terakhir, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $urutan, $pad, '0', STR_PAD_LEFT);
    }
}
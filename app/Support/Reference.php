<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Reference
{
    /**
     * Next readable ID, e.g. BKG-20261205-0001. The last row is locked inside a
     * transaction and the column is unique, so duplicates cannot be stored.
     */
    public static function next(string $model, string $column, string $prefix, int $pad): string
    {
        return DB::transaction(function () use ($model, $column, $prefix, $pad) {
            $query = $model::query();

            if (method_exists($model, 'bootSoftDeletes')) {
                $query->withTrashed();
            }

            $last = $query->where($column, 'like', $prefix.'%')
                ->orderByRaw("LENGTH($column) DESC")
                ->orderByDesc($column)
                ->lockForUpdate()
                ->value($column);

            $number = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

            return $prefix.str_pad((string) $number, $pad, '0', STR_PAD_LEFT);
        });
    }

    public static function dated(string $model, string $prefix, int $pad = 4): string
    {
        return static::next($model, 'reference', $prefix.'-'.now()->format('Ymd').'-', $pad);
    }
}

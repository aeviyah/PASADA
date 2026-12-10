<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Readable IDs (PSG-0001, BKG-20260101-0001 ...). Call inside a DB transaction. */
class IdGenerator
{
    public static function next(string $prefix, string $table, string $column, bool $dated = false, int $pad = 4): string
    {
        $stem = $prefix.'-'.($dated ? now()->format('Ymd').'-' : '');

        return DB::transaction(function () use ($stem, $table, $column, $pad) {
            $last = DB::table($table)->where($column, 'like', $stem.'%')->lockForUpdate()->orderByDesc($column)->value($column);
            $n = $last ? ((int) substr($last, strlen($stem))) + 1 : 1;

            return $stem.str_pad((string) $n, $pad, '0', STR_PAD_LEFT);
        });
    }
}

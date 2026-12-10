<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    public const DEFAULTS = [
        'company_name' => 'PASADA Rail Skit Cooperative',
        'print_footer' => 'PASADA. BOOK. RIDE. TRACK.',
        'booking_cutoff_minutes' => '10',
        'cancel_window_minutes' => '30',
        'earning_per_trip' => '50.00',
        'earning_per_rider' => '3.00',
    ];

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /** Safe to call before migrations have run. */
    public static function get(string $key): string
    {
        try {
            $value = static::query()->whereKey($key)->value('value');
        } catch (\Throwable) {
            $value = null;
        }

        return $value ?? self::DEFAULTS[$key] ?? '';
    }

    public static function put(string $key, string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}

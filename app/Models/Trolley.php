<?php

namespace App\Models;

use App\Enums\TrolleyStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trolley extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'fleet_number', 'plate', 'model', 'capacity', 'status', 'driver_id'];

    protected $casts = [
        'driver_id' => 'integer',
        'status' => TrolleyStatus::class,
        'capacity' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Trolley $trolley) {
            $trolley->code = $trolley->code ?: \App\Support\Reference::next(static::class, 'code', 'SKT-', 4);
        });
    }

    public function setPlateAttribute(string $value): void
    {
        $this->attributes['plate'] = strtoupper(trim($value));
    }

    public function driver()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function maintenance()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function appearances()
    {
        return $this->hasMany(TrolleyAppearance::class);
    }

    public function look(): array
    {
        return array_merge(TrolleyAppearance::defaults(), $this->liveAppearance?->config ?? []);
    }

    public function lightsOn(): bool
    {
        return in_array($this->status, [TrolleyStatus::Active, TrolleyStatus::InService], true);
    }

    public function photos()
    {
        return $this->hasMany(TrolleyPhoto::class);
    }

    public function liveAppearance()
    {
        return $this->hasOne(TrolleyAppearance::class)->ofMany(['version' => 'max'], fn ($q) => $q->where('status', 'approved'));
    }
}

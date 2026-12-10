<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class, 'route_stations')
            ->withPivot(['id', 'sequence_number', 'minutes_from_start', 'is_checkpoint'])
            ->withTimestamps()
            ->orderBy('route_stations.sequence_number');
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    public function fareRules(): HasMany
    {
        return $this->hasMany(FareRule::class);
    }

    /** station_id => sequence_number */
    public function sequenceMap(): array
    {
        return $this->stations->mapWithKeys(fn ($s) => [$s->id => $s->pivot->sequence_number])->all();
    }
}

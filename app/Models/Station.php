<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Station extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'landmark', 'latitude', 'longitude'];

    protected $casts = ['latitude' => 'decimal:7', 'longitude' => 'decimal:7'];

    public function routes()
    {
        return $this->belongsToMany(RailRoute::class, 'route_stations', 'station_id', 'route_id')->withPivot('sequence_number', 'minutes_from_start', 'is_checkpoint')->withTimestamps();
    }
}

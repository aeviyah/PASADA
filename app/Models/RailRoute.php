<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RailRoute extends Model
{
    use SoftDeletes;

    protected $table = 'routes';

    protected $fillable = ['name', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stations()
    {
        return $this->belongsToMany(Station::class, 'route_stations', 'route_id', 'station_id')->withPivot('sequence_number', 'minutes_from_start', 'is_checkpoint')->withTimestamps()->orderByPivot('sequence_number');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class, 'route_id');
    }

    public function fareRule()
    {
        return $this->hasOne(FareRule::class, 'route_id');
    }
}

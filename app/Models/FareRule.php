<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FareRule extends Model
{
    protected $fillable = ['route_id', 'base_fare', 'per_station'];

    protected $casts = [
        'base_fare' => 'decimal:2',
        'per_station' => 'decimal:2',
    ];

    public function route()
    {
        return $this->belongsTo(RailRoute::class, 'route_id')->withTrashed();
    }
}

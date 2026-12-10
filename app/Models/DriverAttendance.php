<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverAttendance extends Model
{
    protected $fillable = ['driver_id', 'time_in', 'time_out'];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    public function hours(): float
    {
        return $this->time_out ? round($this->time_in->diffInMinutes($this->time_out) / 60, 2) : 0.0;
    }

    public function driver()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }
}

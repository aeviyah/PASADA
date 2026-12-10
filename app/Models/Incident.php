<?php

namespace App\Models;

use App\Enums\IncidentStatus;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = ['trip_id', 'driver_id', 'title', 'details', 'status', 'evidence_path'];

    protected $casts = [
        'status' => IncidentStatus::class,
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function driver()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }
}

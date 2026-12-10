<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlightingRecord extends Model
{
    protected $fillable = ['booking_passenger_id', 'station_id', 'recorded_by', 'alighted_at'];

    protected $casts = [
        'alighted_at' => 'datetime',
    ];

    public function rider()
    {
        return $this->belongsTo(BookingPassenger::class, 'booking_passenger_id');
    }

    public function station()
    {
        return $this->belongsTo(Station::class)->withTrashed();
    }
}

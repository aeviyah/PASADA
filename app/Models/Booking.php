<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['reference', 'passenger_id', 'trip_id', 'origin_station_id', 'destination_station_id', 'quantity', 'fare_each', 'total', 'status', 'cancelled_at'];

    protected $casts = [
        'passenger_id' => 'integer',
        'trip_id' => 'integer',
        'quantity' => 'integer',
        'status' => BookingStatus::class,
        'fare_each' => 'decimal:2',
        'total' => 'decimal:2',
        'cancelled_at' => 'datetime',
    ];

    public function passenger()
    {
        return $this->belongsTo(PassengerProfile::class, 'passenger_id');
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function origin()
    {
        return $this->belongsTo(Station::class, 'origin_station_id')->withTrashed();
    }

    public function destination()
    {
        return $this->belongsTo(Station::class, 'destination_station_id')->withTrashed();
    }

    public function riders()
    {
        return $this->hasMany(BookingPassenger::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }

    public function histories()
    {
        return $this->morphMany(StatusHistory::class, 'subject');
    }
}

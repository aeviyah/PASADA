<?php

namespace App\Models;

use App\Enums\TripStatus;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = ['reference', 'route_id', 'trolley_id', 'driver_id', 'departs_at', 'arrives_at', 'status', 'current_sequence', 'completed_at'];

    protected $casts = [
        'route_id' => 'integer',
        'trolley_id' => 'integer',
        'driver_id' => 'integer',
        'current_sequence' => 'integer',
        'status' => TripStatus::class,
        'departs_at' => 'datetime',
        'arrives_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function seatsTaken(): int
    {
        return (int) $this->bookings()->where('status', '!=', 'cancelled')->sum('quantity');
    }

    public function seatsLeft(): int
    {
        return max(0, $this->trolley->capacity - $this->seatsTaken());
    }

    public function route()
    {
        return $this->belongsTo(RailRoute::class, 'route_id')->withTrashed();
    }

    public function trolley()
    {
        return $this->belongsTo(Trolley::class)->withTrashed();
    }

    public function driver()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function trackingUpdates()
    {
        return $this->hasMany(TrackingUpdate::class);
    }

    public function earning()
    {
        return $this->hasOne(DriverEarning::class);
    }

    public function histories()
    {
        return $this->morphMany(StatusHistory::class, 'subject');
    }
}

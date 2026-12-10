<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingPassenger extends Model
{
    protected $fillable = ['booking_id', 'rider_name'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function ticket()
    {
        return $this->hasOne(QrTicket::class);
    }

    public function boarding()
    {
        return $this->hasOne(BoardingRecord::class);
    }

    public function alighting()
    {
        return $this->hasOne(AlightingRecord::class);
    }
}

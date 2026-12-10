<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassengerProfile extends Model
{
    protected $fillable = ['user_id', 'code'];

    protected $casts = [
        'user_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'passenger_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverProfile extends Model
{
    protected $fillable = ['user_id', 'code', 'license_number'];

    protected $casts = [
        'user_id' => 'integer',
        'license_number' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function trips()
    {
        return $this->hasMany(Trip::class, 'driver_id');
    }

    public function trolleys()
    {
        return $this->hasMany(Trolley::class, 'driver_id');
    }

    public function earnings()
    {
        return $this->hasMany(DriverEarning::class, 'driver_id');
    }

    public function attendances()
    {
        return $this->hasMany(DriverAttendance::class, 'driver_id');
    }
}

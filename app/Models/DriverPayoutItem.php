<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPayoutItem extends Model
{
    protected $fillable = ['driver_payout_id', 'driver_earning_id'];

    protected static function booted(): void
    {
        static::deleting(fn () => throw new \DomainException('Financial records cannot be deleted.'));
    }

    public function payout()
    {
        return $this->belongsTo(DriverPayout::class, 'driver_payout_id');
    }

    public function earning()
    {
        return $this->belongsTo(DriverEarning::class, 'driver_earning_id');
    }
}

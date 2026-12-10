<?php

namespace App\Models;

use App\Enums\EarningStatus;
use Illuminate\Database\Eloquent\Model;

class DriverEarning extends Model
{
    protected $fillable = ['driver_id', 'trip_id', 'amount', 'rule_snapshot', 'status'];

    protected $casts = [
        'driver_id' => 'integer',
        'amount' => 'decimal:2',
        'rule_snapshot' => 'array',
        'status' => EarningStatus::class,
    ];

    protected static function booted(): void
    {
        static::deleting(fn () => throw new \DomainException('Financial records cannot be deleted.'));
    }

    public function driver()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function payoutItem()
    {
        return $this->hasOne(DriverPayoutItem::class);
    }
}

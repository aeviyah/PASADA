<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPayout extends Model
{
    protected $fillable = ['driver_id', 'total', 'processed_by', 'paid_at'];

    protected $casts = [
        'driver_id' => 'integer',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::deleting(fn () => throw new \DomainException('Financial records cannot be deleted.'));
    }

    public function driver()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function items()
    {
        return $this->hasMany(DriverPayoutItem::class);
    }
}

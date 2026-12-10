<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'amount', 'method', 'received_by', 'paid_at', 'refund_due_at', 'refunded_at', 'refunded_by', 'refund_note'];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'refund_due_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::deleting(fn () => throw new \DomainException('Financial records cannot be deleted.'));
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /** A paid booking cancelled by staff keeps its payment row; this flags the money as owed back. */
    public function needsRefund(): bool
    {
        return $this->refund_due_at !== null && $this->refunded_at === null;
    }

    public function receipt()
    {
        return $this->hasOne(Receipt::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by')->withTrashed();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = ['payment_id', 'reference'];

    protected static function booted(): void
    {
        static::deleting(fn () => throw new \DomainException('Financial records cannot be deleted.'));
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}

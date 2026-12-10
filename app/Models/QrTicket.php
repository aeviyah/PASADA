<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;

class QrTicket extends Model
{
    protected $fillable = ['booking_passenger_id', 'reference', 'nonce', 'token_hash', 'status', 'used_at'];

    protected $casts = [
        'status' => TicketStatus::class,
        'used_at' => 'datetime',
    ];

    protected $hidden = ['nonce', 'token_hash'];

    public function rider()
    {
        return $this->belongsTo(BookingPassenger::class, 'booking_passenger_id');
    }
}

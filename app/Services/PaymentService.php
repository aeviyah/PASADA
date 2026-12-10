<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\User;
use App\Support\Audit;
use App\Support\Notify;
use App\Support\Reference;
use DomainException;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function recordCash(Booking $booking, User $cashier): Payment
    {
        if (! $cashier->isAdmin()) {
            throw new DomainException('Only an admin can record payments.');
        }

        $payment = DB::transaction(function () use ($booking, $cashier) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->status !== BookingStatus::Pending || $booking->payment()->exists()) {
                throw new DomainException('Only an unpaid pending booking can be paid.');
            }

            $payment = $booking->payment()->create([
                'amount' => $booking->total,
                'method' => 'cash',
                'received_by' => $cashier->id,
                'paid_at' => now(),
            ]);
            $payment->receipt()->create(['reference' => Reference::dated(Receipt::class, 'RCT')]);
            $booking->update(['status' => BookingStatus::Confirmed]);
            $booking->histories()->create(['status' => 'confirmed', 'user_id' => $cashier->id]);

            return $payment;
        }, 3); // retried if MySQL reports a deadlock

        Audit::log('payment.recorded', $payment->receipt->reference);
        Notify::user($booking->passenger->user, 'Payment received', "Receipt {$payment->receipt->reference} is ready.");

        return $payment;
    }
}

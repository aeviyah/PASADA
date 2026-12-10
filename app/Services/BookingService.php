<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\TicketStatus;
use App\Enums\TripStatus;
use App\Models\Booking;
use App\Models\PassengerProfile;
use App\Models\SystemSetting;
use App\Models\Trip;
use App\Support\Audit;
use App\Support\Notify;
use App\Support\Reference;
use App\Support\Rules;
use DomainException;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public const MAX_RIDERS = 10;

    public function __construct(private FareService $fares, private QrCodeService $qr)
    {
    }

    /** @param array<int,string> $riderNames one name per rider */
    public function book(PassengerProfile $passenger, int $tripId, int $originId, int $destinationId, array $riderNames): Booking
    {
        $riderNames = array_values(array_filter(array_map('trim', $riderNames)));
        $quantity = count($riderNames);

        if ($quantity < 1 || $quantity > self::MAX_RIDERS) {
            throw new DomainException('Book between 1 and '.self::MAX_RIDERS.' riders.');
        }

        foreach ($riderNames as $name) {
            if (! preg_match(Rules::NAME, $name)) {
                throw new DomainException("Rider name \"{$name}\" may only contain letters, spaces, hyphens and apostrophes.");
            }
        }

        $booking = DB::transaction(function () use ($passenger, $tripId, $originId, $destinationId, $riderNames, $quantity) {
            // The row lock serialises concurrent bookings of the same trip.
            $trip = Trip::query()->lockForUpdate()->findOrFail($tripId);
            $cutoff = (int) SystemSetting::get('booking_cutoff_minutes');

            if ($trip->status !== TripStatus::Scheduled || $trip->departs_at->lte(now()->addMinutes($cutoff))) {
                throw new DomainException('Booking is closed for this trip.');
            }

            $left = $trip->seatsLeft();

            if ($quantity > $left) {
                throw new DomainException("Only {$left} seat(s) left on this trip.");
            }

            $fare = $this->fares->quote($trip->route, $originId, $destinationId);

            $booking = Booking::create([
                'reference' => Reference::dated(Booking::class, 'BKG'),
                'passenger_id' => $passenger->id,
                'trip_id' => $trip->id,
                'origin_station_id' => $originId,
                'destination_station_id' => $destinationId,
                'quantity' => $quantity,
                'fare_each' => $fare,
                'total' => round($fare * $quantity, 2),
                'status' => BookingStatus::Pending,
            ]);

            foreach ($riderNames as $name) {
                $this->qr->issue($booking->riders()->create(['rider_name' => $name]));
            }

            $booking->histories()->create(['status' => 'pending', 'user_id' => auth()->id()]);

            return $booking;
        }, 3); // retried if MySQL reports a deadlock

        Audit::log('booking.created', $booking->reference);
        Notify::user($passenger->user, 'Booking created', "{$booking->reference} is waiting for payment.");

        return $booking;
    }

    public function cancel(Booking $booking, ?string $reason = null, bool $byStaff = false): void
    {
        DB::transaction(function () use ($booking, $reason, $byStaff) {
            $booking = Booking::query()->with('riders.boarding', 'riders.ticket', 'payment', 'trip')->lockForUpdate()->findOrFail($booking->id);

            if (in_array($booking->status, [BookingStatus::Cancelled, BookingStatus::Completed], true)) {
                throw new DomainException('This booking can no longer be cancelled.');
            }

            if ($booking->riders->contains(fn ($rider) => $rider->boarding !== null)) {
                throw new DomainException('A rider has already boarded.');
            }

            if ($byStaff && blank($reason)) {
                throw new DomainException('A reason is required.');
            }

            $window = (int) SystemSetting::get('cancel_window_minutes');

            if (! $byStaff && $booking->trip->departs_at->lt(now()->addMinutes($window))) {
                throw new DomainException("Cancel at least {$window} minutes before departure.");
            }

            if (! $byStaff && $booking->payment) {
                throw new DomainException('This booking is paid. Ask the station office to cancel it.');
            }

            $booking->update(['status' => BookingStatus::Cancelled, 'cancelled_at' => now()]);

            if ($booking->payment) {
                $booking->payment->update(['refund_due_at' => now(), 'refund_note' => mb_substr((string) $reason, 0, 250)]);
            }

            $booking->riders->each(fn ($rider) => $rider->ticket?->update(['status' => TicketStatus::Cancelled]));
            $booking->histories()->create(['status' => 'cancelled', 'note' => $reason, 'user_id' => auth()->id()]);
        });

        Audit::log('booking.cancelled', $booking->reference, $reason);

        if ($booking->fresh('payment')->payment?->needsRefund()) {
            Audit::log('payment.refund_due', $booking->reference, $reason);
        }

        Notify::user($booking->passenger->user, 'Booking cancelled', "{$booking->reference} was cancelled.");
    }
}

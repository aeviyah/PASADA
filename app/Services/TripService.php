<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\TripStatus;
use App\Enums\TrolleyStatus;
use App\Models\DriverProfile;
use App\Models\Trip;
use App\Models\Trolley;
use App\Support\Audit;
use App\Support\Notify;
use App\Support\Reference;
use DomainException;
use Illuminate\Support\Facades\DB;

class TripService
{
    private const TRANSITIONS = [
        'scheduled' => ['ready', 'delayed', 'cancelled'],
        'ready' => ['in_service', 'delayed', 'cancelled'],
        'delayed' => ['ready', 'in_service', 'cancelled'],
        'in_service' => ['delayed', 'arrived'],
        'arrived' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function __construct(private EarningsService $earnings)
    {
    }

    public function schedule(array $data, ?Trip $trip = null): Trip
    {
        return DB::transaction(function () use ($data, $trip) {
            $departs = \Illuminate\Support\Carbon::parse($data['departs_at']);
            $arrives = \Illuminate\Support\Carbon::parse($data['arrives_at']);

            if ($departs->isPast()) {
                throw new DomainException('Departure must be in the future.');
            }

            if ($arrives->lte($departs)) {
                throw new DomainException('Arrival must be after departure.');
            }

            // Locking the vehicle and driver rows stops two admins double-booking them.
            $trolley = Trolley::query()->lockForUpdate()->findOrFail($data['trolley_id']);
            $driver = DriverProfile::query()->with('user')->lockForUpdate()->findOrFail($data['driver_id']);

            if (in_array($trolley->status, [TrolleyStatus::Maintenance, TrolleyStatus::Inactive], true)) {
                throw new DomainException('That skit is inactive or under maintenance.');
            }

            if (! $driver->user->is_active || $driver->user->trashed()) {
                throw new DomainException('That driver is inactive.');
            }

            $overlap = Trip::query()
                ->when($trip, fn ($q) => $q->whereKeyNot($trip->id))
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->where('departs_at', '<', $arrives)
                ->where('arrives_at', '>', $departs)
                ->where(fn ($q) => $q->where('trolley_id', $trolley->id)->orWhere('driver_id', $driver->id))
                ->exists();

            if ($overlap) {
                throw new DomainException('The driver or skit already has a trip in that time window.');
            }

            if ($trip) {
                if ($trip->seatsTaken() > $trolley->capacity) {
                    throw new DomainException('The new skit has fewer seats than are already booked.');
                }

                if ($trip->bookings()->exists() && (int) $data['route_id'] !== $trip->route_id) {
                    throw new DomainException('The route cannot change after riders have booked.');
                }

                $trip->update($data);
                Audit::log('trip.updated', $trip->reference);
                Notify::user($driver->user, 'Schedule changed', "{$trip->reference} now departs {$departs->format('M d, g:i A')}.");
                $trip->bookings()->with('passenger.user')->where('status', '!=', 'cancelled')->get()
                    ->each(fn ($b) => Notify::user($b->passenger->user, 'Schedule changed', "Your trip {$trip->reference} was updated."));

                return $trip;
            }

            $trip = Trip::create($data + ['reference' => Reference::dated(Trip::class, 'TRP', 3), 'status' => TripStatus::Scheduled]);
            Audit::log('trip.created', $trip->reference);
            Notify::user($driver->user, 'New trip assigned', "{$trip->reference} departs {$departs->format('M d, g:i A')}.");

            return $trip;
        });
    }

    /** @return array<int,TripStatus> */
    public function nextStatuses(Trip $trip): array
    {
        return array_map(fn ($s) => TripStatus::from($s), self::TRANSITIONS[$trip->status->value]);
    }

    public function transition(Trip $trip, TripStatus $to, ?string $note = null): void
    {
        DB::transaction(function () use ($trip, $to, $note) {
            $locked = Trip::query()->lockForUpdate()->findOrFail($trip->id);

            if (! in_array($to->value, self::TRANSITIONS[$locked->status->value], true)) {
                throw new DomainException("A trip cannot go from {$locked->status->getLabel()} to {$to->getLabel()}.");
            }

            $locked->update(['status' => $to, 'completed_at' => $to === TripStatus::Completed ? now() : null]);
            $locked->histories()->create(['status' => $to->value, 'note' => $note, 'user_id' => auth()->id()]);

            if ($to === TripStatus::InService) {
                $locked->trolley->update(['status' => TrolleyStatus::InService]);
            }

            if (in_array($to, [TripStatus::Completed, TripStatus::Cancelled], true) && $locked->trolley->status === TrolleyStatus::InService) {
                $locked->trolley->update(['status' => TrolleyStatus::Active]);
            }

            if ($to === TripStatus::Completed) {
                $locked->bookings()->where('status', BookingStatus::Confirmed)->update(['status' => BookingStatus::Completed]);
                $this->earnings->recordFor($locked);
            }

            if ($to === TripStatus::Cancelled) {
                $bookings = app(BookingService::class);
                $locked->bookings()->whereIn('status', ['pending', 'confirmed'])->get()
                    ->each(fn ($b) => $bookings->cancel($b, 'Trip cancelled'.($note ? ": {$note}" : ''), byStaff: true));
            }
        });

        $trip->refresh();
        Audit::log('trip.'.$to->value, $trip->reference, $note);

        if (in_array($to, [TripStatus::Delayed, TripStatus::Completed, TripStatus::InService], true)) {
            $trip->bookings()->with('passenger.user')->where('status', '!=', 'cancelled')->get()
                ->each(fn ($b) => Notify::user($b->passenger->user, 'Trip '.$to->getLabel(), "Trip {$trip->reference} is now {$to->getLabel()}."));
        }
    }

    public function checkpoint(Trip $trip, int $stationId, int $userId): void
    {
        if (! in_array($trip->status, [TripStatus::InService, TripStatus::Delayed], true)) {
            throw new DomainException('Checkpoints can only be posted while the trip is running.');
        }

        $station = $trip->route->stations()->whereKey($stationId)->first()
            ?? throw new DomainException('That station is not on this route.');

        $sequence = (int) $station->pivot->sequence_number;

        if ($trip->current_sequence !== null && $sequence <= $trip->current_sequence) {
            throw new DomainException('That checkpoint was already passed.');
        }

        DB::transaction(function () use ($trip, $stationId, $userId, $sequence) {
            $trip->trackingUpdates()->create(['station_id' => $stationId, 'recorded_by' => $userId]);
            $trip->update(['current_sequence' => $sequence]);
        });

        $trip->bookings()->with('passenger.user')->where('status', 'confirmed')->get()
            ->each(fn ($b) => Notify::user($b->passenger->user, 'Checkpoint update', "{$trip->reference} passed {$station->name}."));
    }
}

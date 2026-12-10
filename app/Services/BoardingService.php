<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\TicketStatus;
use App\Enums\TripStatus;
use App\Models\BookingPassenger;
use App\Models\QrTicket;
use App\Models\Trip;
use App\Models\User;
use App\Support\Audit;
use DomainException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BoardingService
{
    public function __construct(private QrCodeService $qr)
    {
    }

    /** Accepts the scanned QR token or, as a manual fallback, the TKT- reference. */
    public function resolve(string $code): QrTicket
    {
        $code = trim($code);
        $ticket = str_starts_with(strtoupper($code), 'TKT-')
            ? QrTicket::query()->where('reference', strtoupper($code))->first()
            : $this->qr->find($code);

        return $ticket ?? throw new DomainException('Ticket not found.');
    }

    public function board(Trip $trip, string $code, int $stationId, User $driver, ?Carbon $at = null): BookingPassenger
    {
        $this->authorizeDriver($trip, $driver);

        if (! in_array($trip->status, [TripStatus::Ready, TripStatus::InService, TripStatus::Delayed], true)) {
            throw new DomainException('Mark the trip Ready or Start it before boarding.');
        }

        $this->assertOnRoute($trip, $stationId);

        return DB::transaction(function () use ($trip, $code, $stationId, $driver, $at) {
            $ticket = QrTicket::query()->lockForUpdate()->findOrFail($this->resolve($code)->id);
            $rider = $ticket->rider()->with('booking', 'boarding')->first();

            if ($rider->booking->trip_id !== $trip->id) {
                throw new DomainException('This ticket is for a different trip.');
            }

            if ($ticket->status === TicketStatus::Cancelled) {
                throw new DomainException('This ticket was cancelled.');
            }

            if ($ticket->status === TicketStatus::Used || $rider->boarding) {
                throw new DomainException('This ticket was already used.');
            }

            if ($rider->booking->status !== BookingStatus::Confirmed) {
                throw new DomainException('This booking is not paid yet.');
            }

            $rider->boarding()->create(['station_id' => $stationId, 'recorded_by' => $driver->id, 'boarded_at' => $at ?? now()]);
            $ticket->update(['status' => TicketStatus::Used, 'used_at' => $at ?? now()]);
            Audit::log('rider.boarded', $ticket->reference);

            return $rider;
        });
    }

    public function alight(Trip $trip, int $riderId, int $stationId, User $driver, ?Carbon $at = null): void
    {
        $this->authorizeDriver($trip, $driver);
        $this->assertOnRoute($trip, $stationId);

        DB::transaction(function () use ($trip, $riderId, $stationId, $driver, $at) {
            $rider = BookingPassenger::query()->with('booking', 'boarding', 'alighting')->lockForUpdate()->findOrFail($riderId);

            if ($rider->booking->trip_id !== $trip->id) {
                throw new DomainException('This rider is not on this trip.');
            }

            if (! $rider->boarding) {
                throw new DomainException('The rider has not boarded yet.');
            }

            if ($rider->alighting) {
                throw new DomainException('The rider already alighted.');
            }

            $rider->alighting()->create(['station_id' => $stationId, 'recorded_by' => $driver->id, 'alighted_at' => $at ?? now()]);
            Audit::log('rider.alighted', $rider->booking->reference);
        });
    }

    private function authorizeDriver(Trip $trip, User $driver): void
    {
        if ($trip->driver_id !== $driver->driverProfile?->id) {
            throw new DomainException('This is not your trip.');
        }
    }

    private function assertOnRoute(Trip $trip, int $stationId): void
    {
        if (! $trip->route->stations()->whereKey($stationId)->exists()) {
            throw new DomainException('That station is not on this route.');
        }
    }
}

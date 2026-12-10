<?php

use App\Enums\TripStatus;
use App\Services\BoardingService;
use App\Services\EarningsService;
use App\Services\PaymentService;
use App\Services\TripService;

function paidTicket(array $world): string
{
    $booking = book($world, makeUser('passenger'));
    app(PaymentService::class)->recordCash($booking, $world['admin']);

    return $booking->riders()->first()->ticket->reference;
}

it('uses a QR ticket only once', function () {
    $world = makeWorld();
    $code = paidTicket($world);
    app(TripService::class)->transition($world['trip'], TripStatus::Ready);
    $boarding = app(BoardingService::class);
    $boarding->board($world['trip'], $code, $world['stations'][0]->id, $world['driver']);

    expect(fn () => $boarding->board($world['trip'], $code, $world['stations'][0]->id, $world['driver']))
        ->toThrow(DomainException::class, 'already used');
});

it('refuses alighting before boarding', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));

    app(BoardingService::class)->alight($world['trip'], $booking->riders()->first()->id, $world['stations'][2]->id, $world['driver']);
})->throws(DomainException::class, 'not boarded');

it('computes earnings and pays them only once', function () {
    $world = makeWorld();
    $code = paidTicket($world);
    $trips = app(TripService::class);
    $trips->transition($world['trip'], TripStatus::Ready);
    app(BoardingService::class)->board($world['trip'], $code, $world['stations'][0]->id, $world['driver']);

    foreach ([TripStatus::InService, TripStatus::Arrived, TripStatus::Completed] as $status) {
        $trips->transition($world['trip'], $status);
    }

    $profile = $world['driver']->driverProfile;
    $payout = app(EarningsService::class)->payout($profile, $world['admin']);

    expect((float) $payout->total)->toBe(53.0)
        ->and(fn () => app(EarningsService::class)->payout($profile, $world['admin']))->toThrow(DomainException::class);
});

it('blocks overlapping assignments', function () {
    $world = makeWorld();
    $trip = $world['trip'];

    app(TripService::class)->schedule($trip->only('route_id', 'trolley_id', 'driver_id') + [
        'departs_at' => $trip->departs_at->toDateTimeString(),
        'arrives_at' => $trip->arrives_at->toDateTimeString(),
    ]);
})->throws(DomainException::class, 'already has a trip');

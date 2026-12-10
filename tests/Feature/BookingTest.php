<?php

use App\Models\FareRule;
use App\Services\BookingService;

it('never exceeds capacity', function () {
    $world = makeWorld(capacity: 2);
    book($world, makeUser('passenger'), ['Ana Cruz', 'Ben Cruz']);

    expect(fn () => book($world, makeUser('passenger')))->toThrow(DomainException::class);
});

it('keeps the fare snapshot when fare rules change', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));
    FareRule::query()->update(['base_fare' => 99]);

    expect((float) $booking->fresh()->fare_each)->toBe(20.0);
});

it('rejects destination before origin', function () {
    $world = makeWorld();

    app(BookingService::class)->book(
        makeUser('passenger')->passengerProfile, $world['trip']->id,
        $world['stations'][2]->id, $world['stations'][0]->id, ['Juan Cruz']
    );
})->throws(DomainException::class);

it('rejects digits in rider names', function () {
    book(makeWorld(), makeUser('passenger'), ['R2D2']);
})->throws(DomainException::class);

it('revokes QR tickets on cancellation', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));
    app(BookingService::class)->cancel($booking);

    expect($booking->riders()->first()->ticket->status->value)->toBe('cancelled');
});

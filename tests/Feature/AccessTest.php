<?php

use App\Services\AppearanceService;
use App\Services\ChatbotService;
use App\Services\PaymentService;

it('rejects wrong-role users from other panels', function () {
    $this->actingAs(makeUser('passenger'))->get('/admin')->assertForbidden();
    $this->flushSession();
    $this->actingAs(makeUser('driver'))->get('/passenger')->assertForbidden();
});

it('blocks a passenger from another passenger\'s ticket', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));
    $ticket = $booking->riders()->first()->ticket;

    $this->actingAs(makeUser('passenger'))->get(route('print', ['ticket', $ticket->id, 'pdf']))->assertForbidden();
});

it('blocks a driver from another driver\'s earnings', function () {
    $other = makeUser('driver');

    $this->actingAs(makeUser('driver'))->get(route('print', ['earnings', $other->driverProfile->id, 'pdf']))->assertForbidden();
});

it('shows no names or amounts on public verify and track', function () {
    $world = makeWorld();
    $passenger = makeUser('passenger');
    $passenger->update(['name' => 'Secret Name']);
    $booking = book($world, $passenger, ['Secret Rider']);
    $payment = app(PaymentService::class)->recordCash($booking, $world['admin']);

    foreach (['/verify?ref='.$payment->receipt->reference, '/track?ref='.$booking->reference] as $url) {
        $this->get($url)->assertOk()->assertDontSee('Secret')->assertDontSee('20.00');
    }
});

it('hides admin-only chatbot topics from passengers', function () {
    $reply = app(ChatbotService::class)->reply(makeUser('passenger'), 'show collections');

    expect($reply)->toContain('admins only');
});

it('lets only the assigned driver submit a skit look, which an admin approves', function () {
    $world = makeWorld();
    $trolley = $world['trip']->trolley;
    $service = app(AppearanceService::class);

    expect(fn () => $service->save($trolley, [], makeUser('driver'), true))->toThrow(DomainException::class);

    $look = $service->save($trolley, ['material' => 'steel'], $world['driver'], true);
    $service->review($look, true, $world['admin']);

    expect($trolley->liveAppearance()->first()->config['material'])->toBe('steel');
});

it('loads the main pages for each role', function () {
    config(['pasada.admin_2fa' => false]);
    $world = makeWorld();

    foreach (['/', '/trips', '/routes', '/fleet', '/help', '/track', '/verify'] as $url) {
        $this->get($url)->assertOk();
    }

    $pages = [
        [$world['admin'], ['', '/users', '/trolleys', '/routes', '/stations', '/fare-rules', '/trips', '/bookings', '/payments', '/driver-earnings', '/incidents', '/announcements', '/trolley-appearances', '/activity-logs'], '/admin'],
        [$world['driver'], ['/dashboard', '/trips', '/manifest', '/attendance', '/earnings', '/incidents', '/skit'], '/driver'],
        [makeUser('passenger'), ['/dashboard', '/trips', '/bookings', '/tickets', '/journeys', '/tracking'], '/passenger'],
    ];

    foreach ($pages as [$user, $paths, $prefix]) {
        $this->flushSession();

        foreach ($paths as $path) {
            $this->actingAs($user)->get($prefix.$path)->assertOk();
        }
    }
});

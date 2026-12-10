<?php

use App\Enums\TripStatus;
use App\Models\BoardingRecord;
use App\Models\ChatFaqEntry;
use App\Services\ChatbotService;
use App\Services\PaymentService;
use App\Services\TripService;

it('applies a queued offline boarding only once', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));
    app(PaymentService::class)->recordCash($booking, $world['admin']);
    app(TripService::class)->transition($world['trip'], TripStatus::Ready);

    $payload = ['actions' => [[
        'key' => 'abc-123', 'type' => 'board', 'trip_id' => $world['trip']->id,
        'station_id' => $world['stations'][0]->id, 'at' => now()->toIso8601String(),
        'code' => $booking->riders()->first()->ticket->reference,
    ]]];

    $this->actingAs($world['driver'])->postJson('/driver-sync', $payload)->assertOk()->assertJsonPath('results.0.accepted', true);
    $this->actingAs($world['driver'])->postJson('/driver-sync', $payload)->assertOk()->assertJsonPath('results.0.accepted', true);

    expect(BoardingRecord::count())->toBe(1);
});

it('refuses offline sync from passengers', function () {
    $this->actingAs(makeUser('passenger'))->postJson('/driver-sync', ['actions' => []])->assertForbidden();
});

it('keeps admin chatbot answers away from passengers', function () {
    ChatFaqEntry::create(['title' => 'Safe', 'keywords' => 'vault', 'audience' => 'admin', 'body' => 'Office only']);
    $bot = app(ChatbotService::class);

    expect($bot->reply(makeUser('passenger'), 'where is the vault'))->not->toContain('Office only')
        ->and($bot->reply(makeUser('admin'), 'where is the vault'))->toContain('Office only');
});

it('opens the new admin pages for admins only', function () {
    config(['pasada.admin_2fa' => false]);
    $admin = makeUser('admin');

    foreach (['/admin/settings', '/admin/insights', '/admin/feedback', '/admin/login-history', '/admin/export-history', '/admin/chatbot-answers'] as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }

    $this->flushSession();
    $this->actingAs(makeUser('auditor'))->get('/admin/settings')->assertForbidden();
});

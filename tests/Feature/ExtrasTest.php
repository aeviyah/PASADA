<?php

use App\Models\Payment;
use App\Services\BookingService;
use App\Services\PaymentService;

it('flags a staff-cancelled paid booking for refund and keeps the payment row', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));
    $payment = app(PaymentService::class)->recordCash($booking, $world['admin']);

    $this->actingAs($world['admin']);
    app(BookingService::class)->cancel($booking, 'Trip cancelled', true);

    $payment->refresh();
    expect($payment->needsRefund())->toBeTrue()
        ->and($payment->refund_note)->toBe('Trip cancelled')
        ->and(fn () => $payment->delete())->toThrow(DomainException::class)
        ->and(Payment::count())->toBe(1);
});

it('does not flag a refund for an unpaid booking', function () {
    $world = makeWorld();
    $booking = book($world, makeUser('passenger'));

    $this->actingAs($world['admin']);
    app(BookingService::class)->cancel($booking, 'Duplicate', true);

    expect(Payment::count())->toBe(0);
});

it('lets only an admin download the SQL backup and logs it', function () {
    config(['pasada.admin_2fa' => false]);
    $admin = makeUser('admin');

    $this->actingAs(makeUser('passenger'))->get(route('backup.download'))->assertForbidden();
    $this->flushSession();

    $response = $this->actingAs($admin)->get(route('backup.download'));
    $response->assertOk();
    expect($response->streamedContent())->toContain('CREATE TABLE')->toContain($admin->email);
    $this->assertDatabaseHas('activity_logs', ['action' => 'backup.downloaded', 'user_id' => $admin->id]);
});

it('switches to Filipino, remembers it for the user, and rejects unknown languages', function () {
    $this->get('/')->assertSee('Trips');
    $this->get(route('lang', 'fil'))->assertRedirect();
    $this->get('/')->assertSee('Mga Biyahe');
    $this->get(route('lang', 'xx'))->assertNotFound();

    $user = makeUser('passenger');
    $this->actingAs($user)->get(route('lang', 'fil'));
    expect($user->fresh()->locale)->toBe('fil');
});

it('saves a valid theme preference and rejects an invalid one', function () {
    $user = makeUser('passenger');

    $this->actingAs($user)->postJson(route('preferences.theme'), ['theme' => 'light'])->assertNoContent();
    expect($user->fresh()->theme_preference)->toBe('light');
    $this->actingAs($user)->postJson(route('preferences.theme'), ['theme' => 'neon'])->assertUnprocessable();
});

it('requires the current password to log out other devices', function () {
    $user = makeUser('passenger');

    $this->actingAs($user)->post(route('logout.others'), ['password' => 'wrong'])->assertSessionHasErrors('password');
    $this->actingAs($user)->post(route('logout.others'), ['password' => 'Secret#Passw0rd'])->assertSessionHasNoErrors();
});

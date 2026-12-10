<?php

use App\Services\StationHallService;
use Filament\Pages\Auth\Login;
use Livewire\Livewire;

it('shows REAL seat availability on the Station Hall data feed', function () {
    $world = makeWorld(5);
    book($world, makeUser('passenger'), ['Juan Cruz', 'Ana Cruz']);

    $slide = collect($this->getJson('/station/data')->assertOk()->json('slides'))->firstWhere('trip', $world['trip']->reference);

    expect($slide)->not->toBeNull()
        ->and($slide['capacity'])->toBe(5)->and($slide['occupied'])->toBe(2)->and($slide['available'])->toBe(3)
        ->and($slide['availability'])->toBe('available');
});

it('classifies availability labels from capacity, not from random numbers', function () {
    $s = app(StationHallService::class);
    expect($s->availability('scheduled', 10, 10))->toBe('available')
        ->and($s->availability('scheduled', 10, 2))->toBe('almost_full')
        ->and($s->availability('scheduled', 10, 0))->toBe('full')
        ->and($s->availability('ready', 10, 5))->toBe('boarding')
        ->and($s->availability('in_service', 10, 5))->toBe('departed');
});

it('keeps passenger boarding points private on the public fleet map', function () {
    $world = makeWorld(5);
    book($world, makeUser('passenger'));
    $code = $world['trip']->trolley->code;

    $pub = $this->getJson("/fleet/{$code}/map")->assertOk()->json();
    expect($pub['live_gps'])->toBeFalse()->and($pub['map']['audience'])->toBe('public');
    foreach ($pub['map']['points'] as $p) { expect($p['boarding'])->toBe(0)->and($p['dropoff'])->toBe(0); }
    expect(json_encode($pub))->not->toContain('Juan Cruz');

    $staff = $this->actingAs($world['admin'])->getJson("/fleet/{$code}/map")->json();
    expect($staff['map']['audience'])->toBe('staff')->and($staff['map']['points'][0]['boarding'])->toBe(1);

    $this->flushSession();
    $other = $this->actingAs(makeUser('passenger'))->getJson("/fleet/{$code}/map")->json();
    expect($other['map']['audience'])->toBe('passenger')->and($other['map']['points'][0]['boarding'])->toBe(0);
});

it('persists the language across public pages', function () {
    $this->get('/lang/fil')->assertRedirect();
    $this->get('/station')->assertOk()->assertSee('PASADA Live na Display ng Skit');
    $this->get('/lang/en')->assertRedirect();
    $this->get('/station')->assertOk()->assertSee('PASADA Live Trolley Display');
});

it('renders friendly themed error pages without leaking internals', function () {
    $this->get('/definitely-missing')->assertNotFound()->assertSee('Page not found')->assertDontSee('Stack trace');
    $this->actingAs(makeUser('passenger'))->get('/admin')->assertForbidden()->assertSee('Not allowed');
});

it('lets a driver sign in and reach a dashboard that renders', function () {
    $driver = makeUser('driver', 'drv@example.test');
    $this->get('/driver/login')->assertOk()->assertSee('pb-roles', false);

    Livewire::test(Login::class)->set('data.email', 'drv@example.test')->set('data.password', 'wrong-pass')->call('authenticate')->assertHasErrors(['data.email']);

    $this->actingAs($driver)->get('/driver/dashboard')->assertOk();
    $this->actingAs($driver)->get('/driver/trips')->assertOk();
});

it('serves the blue design system and no red brand colours on public pages', function () {
    $css = file_get_contents(public_path('css/pasada-blue.css'));
    expect($css)->toContain('--pb-primary');
    foreach (['/', '/station', '/fleet'] as $u) { $this->get($u)->assertOk()->assertSee('pasada-blue.css', false)->assertDontSee('#E11D2E', false); }
});

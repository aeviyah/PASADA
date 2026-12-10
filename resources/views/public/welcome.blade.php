<!doctype html>
<html lang="{{ app()->getLocale() === 'fil' ? 'fil' : 'en' }}" data-theme="{{ auth()->user()?->theme_preference === 'light' || request()->cookie('pasada_theme') === 'light' ? 'light' : 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Welcome | PASADA</title>
    <link rel="icon" href="{{ asset('images/favicon.svg') }}">
    <script>window.PASADA_PREFS = {theme: @json(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: 'dark')), url: null, token: ''};</script>
    <script src="{{ asset('js/pasada-prefs.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-rb.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-blue.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-glass.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-welcome.css') }}">
</head>
<body class="psd-site wl-body">
<x-pasada.scene />

{{-- one chibi, reused with different shirts --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
    <symbol id="chibi" viewBox="0 0 40 64">
        <g class="arm l"><rect x="3" y="34" width="7" height="16" rx="3.5" fill="#FFD9B8"/></g>
        <g class="arm r"><rect x="30" y="34" width="7" height="16" rx="3.5" fill="#FFD9B8"/></g>
        <rect x="9" y="34" width="22" height="22" rx="8" fill="var(--shirt,#E2674A)"/>
        <rect x="11" y="52" width="7" height="10" rx="3" fill="#35506B"/><rect x="22" y="52" width="7" height="10" rx="3" fill="#35506B"/>
        <circle cx="20" cy="20" r="14" fill="#FFD9B8"/>
        <path d="M6 18C6 6 16 3 21 3c9 0 14 6 13 15-3-6-8-8-14-8S9 12 6 18z" fill="var(--hair,#2B1B12)"/>
        <ellipse cx="20" cy="5" rx="17" ry="4" fill="#D9B060" stroke="#8B5E3C" stroke-width="1.2"/>
        <circle cx="14.5" cy="21" r="2.2" fill="#1B1B22"/><circle cx="25.5" cy="21" r="2.2" fill="#1B1B22"/>
        <circle cx="15.2" cy="20.2" r=".8" fill="#fff"/><circle cx="26.2" cy="20.2" r=".8" fill="#fff"/>
        <circle cx="10.5" cy="26" r="2.6" fill="#FF9AA2" opacity=".6"/><circle cx="29.5" cy="26" r="2.6" fill="#FF9AA2" opacity=".6"/>
        <path d="M16.5 27c1.8 2.2 5.2 2.2 7 0" stroke="#7A3B2E" stroke-width="1.5" fill="none" stroke-linecap="round"/>
    </symbol>
</defs></svg>

<main class="wl" data-welcome data-portal="{{ route('home') }}">
    <header class="wl-hero">
        <div class="wl-logo"><span class="ring"></span><img src="{{ asset('images/logo.svg') }}" alt="PASADA logo" width="96" height="96"></div>
        <h1 class="wl-title" aria-label="PASADA">@foreach(str_split('PASADA') as $i => $ch)<span style="--i:{{ $i }}">{{ $ch }}</span>@endforeach</h1>
        <p class="wl-tag">{{ $welcome['tagline'] }}</p>
        <p class="wl-org">{{ $welcome['org'] }}</p>
    </header>

    <section class="wl-cards" aria-label="About PASADA">
        @foreach($welcome['cards'] as $i => $card)
            <button type="button" class="wl-card" style="--i:{{ $i }}" aria-pressed="false">
                <span class="in">
                    <span class="f"><b class="ic" aria-hidden="true">{{ $card['icon'] }}</b><strong>{{ $card['title'] }}</strong><small>Tap to flip</small></span>
                    <span class="b"><strong>{{ $card['title'] }}</strong><span>{{ $card['text'] }}</span></span>
                </span>
            </button>
        @endforeach
    </section>

    <div class="wl-cta">
        <button type="button" class="pb-btn wl-enter" data-enter>Enter the station &rarr;</button>
        <a class="wl-skip" href="{{ route('home') }}">Skip intro</a>
        <small>Click the button, press Enter, scroll or swipe up</small>
    </div>

    {{-- rails with skits full of chibis --}}
    <div class="wl-track" aria-hidden="true">
        @php
            $looks = [
                ['--d' => '22s', '--delay' => '-3s', 'cfg' => ['paint' => 'leaf', 'tone' => 'leaf', 'canopy' => 'curved', 'material' => 'bamboo'], 'riders' => [['#E2674A', '#2B1B12'], ['#3DA5C7', '#5A3A22'], ['#F2BA4B', '#1B1B22']]],
                ['--d' => '30s', '--delay' => '-15s', 'cfg' => ['paint' => 'coral', 'tone' => 'coral', 'canopy' => 'flat', 'material' => 'bamboo'], 'riders' => [['#4FA36B', '#1B1B22'], ['#E2674A', '#5A3A22']]],
            ];
        @endphp
        @foreach($looks as $k => $look)
            <div class="wl-skit {{ $k === 0 ? 'lead' : '' }}" style="--d:{{ $look['--d'] }};--delay:{{ $look['--delay'] }}">
                <x-pasada.skit :config="$look['cfg']" running />
                @foreach($look['riders'] as $r => [$shirt, $hair])
                    <button type="button" class="wl-rider" tabindex="-1" style="--shirt:{{ $shirt }};--hair:{{ $hair }};left:{{ 18 + $r * 22 }}%;--w:{{ $r * .35 }}s" data-chibi aria-hidden="true">
                        <svg viewBox="0 0 40 64"><use href="#chibi"/></svg>
                    </button>
                @endforeach
            </div>
        @endforeach
        <div class="wl-rails"></div>
    </div>
    <div class="wl-bubble" data-bubble hidden></div>
</main>

<div class="wl-valance" aria-hidden="true"></div>
<div class="wl-curtain l" aria-hidden="true"></div><div class="wl-curtain r" aria-hidden="true"></div>
<div class="wl-tie l" aria-hidden="true"><i></i><b></b></div><div class="wl-tie r" aria-hidden="true"><i></i><b></b></div>
<div class="wl-flash"></div>
<script src="{{ asset('js/pasada-welcome.js') }}" defer></script>
</body>
</html>

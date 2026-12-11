<!doctype html>
<html lang="{{ app()->getLocale() === 'fil' ? 'fil' : 'en' }}" data-theme="{{ auth()->user()?->theme_preference === 'dark' || request()->cookie('pasada_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="refresh" content="0;url={{ route('home') }}">
    <title>PASADA</title>
    <link rel="icon" href="{{ asset('images/favicon.svg') }}">
    <script>window.PASADA_PREFS = {theme: @json(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: 'light')), url: null, token: ''};</script>
    <script>window.location.replace(@json(route('home')));</script>
    <link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-rb.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-blue.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-glass.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-redesign.css') }}">
</head>
<body class="psd-site">
    <main class="pz-entry-fallback">
        <section class="pz-entry-card" aria-labelledby="entry-title">
            <img src="{{ asset('images/logo.svg') }}" alt="" width="64" height="64">
            <p class="pz-entry-eyebrow">PASADA · BOOK · RIDE · TRACK</p>
            <h1 id="entry-title">{{ $welcome['tagline'] }}</h1>
            <p>{{ $welcome['org'] }}</p>
            <nav aria-label="Continue to PASADA">
                <a class="pz-btn" href="{{ route('home') }}">Open PASADA &rarr;</a>
                <a class="pz-btn ghost" href="{{ route('public.trips') }}">{{ __('pasada.trips') }} &rarr;</a>
            </nav>
        </section>
    </main>
</body>
</html>

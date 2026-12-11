@props(['title' => 'PASADA', 'active' => null])
<!doctype html>
<html lang="{{ app()->getLocale() === 'fil' ? 'fil' : 'en' }}" class="no-js" data-theme="{{ auth()->user()?->theme_preference === 'dark' || request()->cookie('pasada_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#131B27">
    @auth<meta name="theme-url" content="{{ route('preferences.theme') }}">@endauth
    <title>{{ $title }} | PASADA</title>
    <link rel="icon" href="{{ asset('images/favicon.svg') }}">
    <script>
        window.PASADA_PREFS = {theme: @json(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: 'light')), url: @json(auth()->check() ? route('preferences.theme') : null), token: @json(csrf_token())};
    </script>
    <script src="{{ asset('js/pasada-prefs.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-rb.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-blue.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-glass.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-redesign.css') }}?v={{ filemtime(public_path('css/pasada-redesign.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-modern.css') }}?v={{ filemtime(public_path('css/pasada-modern.css')) }}">
    @stack('head')
</head>
<body class="psd-site">
    <div class="pz-ambient" aria-hidden="true"><i class="pz-ambient-light pz-ambient-light--blue"></i><i class="pz-ambient-light pz-ambient-light--cyan"></i></div>
    @include('partials.startup-splash')
    <a href="#main" class="pb-btn" style="position:absolute;left:-9999px" onfocus="this.style.left='8px'" onblur="this.style.left='-9999px'">{{ __('pasada.skip') }}</a>
    <x-pasada.scene />
    @php $here = request()->route()?->getName(); @endphp
    <header class="pz-nav pz-glass">
        <a href="{{ route('home') }}" class="pz-brand"><img src="{{ asset('images/logo.svg') }}" alt="">PASADA</a>
        <nav class="pz-links" id="pz-links" aria-label="{{ __('pasada.navigation') }}">
            @foreach(['public.station' => 'station', 'public.trips' => 'trips', 'public.routes' => 'routes', 'public.fleet' => 'fleet', 'public.track' => 'track', 'public.verify' => 'verify', 'public.help' => 'help'] as $r => $k)
                <a href="{{ route($r) }}" @if($here === $r) aria-current="page" @endif>{{ __('pasada.'.$k) }}</a>
            @endforeach
        </nav>
        <div class="pz-tools">
            <button type="button" class="pz-ico" data-theme-toggle title="{{ __('pasada.theme_toggle') }}" aria-label="{{ __('pasada.theme_toggle') }}">◐</button>
            <button type="button" class="pz-ico pz-hide-s" id="psd-motion" aria-pressed="false" data-pause="{{ __('pasada.pause') }}" data-resume="{{ __('pasada.resume') }}">{{ __('pasada.pause') }}</button>
            <a class="pz-ico" href="{{ route('lang', app()->getLocale() === 'fil' ? 'en' : 'fil') }}" aria-label="{{ __('pasada.lang_toggle') }}" hreflang="{{ app()->getLocale() === 'fil' ? 'en' : 'fil' }}">{{ app()->getLocale() === 'fil' ? 'EN' : 'FIL' }}</a>
            <a class="pz-btn" href="{{ url('/passenger/login') }}">{{ __('pasada.login') }}</a>
            <button type="button" class="pz-ico pz-burger" id="pz-burger" aria-label="{{ __('pasada.menu') }}" aria-expanded="false" aria-controls="pz-links">☰</button>
        </div>
    </header>
    <main id="main">{{ $slot }}</main>
    <footer><b>PASADA</b>{{ __('pasada.footer') }}<br><small style="letter-spacing:.08em;text-transform:none">{{ app()->getLocale() === 'fil' ? 'Checkpoint na iniulat ng driver ang mga posisyon, hindi GPS.' : 'Positions are driver-reported checkpoints, not GPS.' }}</small></footer>
    <script src="{{ asset('js/pasada-site.js') }}?v={{ filemtime(public_path('js/pasada-site.js')) }}" defer></script>
    <script src="{{ asset('js/pasada-fx.js') }}" defer></script>
    <script src="{{ asset('js/pasada-interactive.js') }}" defer></script>
    <script src="{{ asset('js/pasada-fx2.js') }}" defer></script>
</body>
</html>

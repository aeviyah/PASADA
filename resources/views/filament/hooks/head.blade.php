<meta name="theme-color" content="#131B27">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>window.PASADA_PREFS = {theme: @json(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: null)), url: @json(auth()->check() ? route('preferences.theme') : null), token: @json(csrf_token())};</script>
<script src="{{ asset('js/pasada-prefs.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-rb.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-blue.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-glass.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-polish.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-redesign.css') }}?v={{ filemtime(public_path('css/pasada-redesign.css')) }}">
<link rel="stylesheet" href="{{ asset('css/pasada-modern.css') }}?v={{ filemtime(public_path('css/pasada-modern.css')) }}">
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
<script src="{{ asset('vendor/leaflet/leaflet.js') }}" defer></script>
<script src="{{ asset('js/pasada-routemap.js') }}" defer></script>
<script src="{{ asset('js/pasada-fx2.js') }}" defer></script>
<script src="{{ asset('js/pasada-interactive.js') }}" defer></script>
<script src="{{ asset('js/pasada-skit.js') }}"></script>

<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>@yield('title', 'PASADA') · BOOK. RIDE. TRACK.</title>
<link rel="icon" href="{{ asset('images/favicon.svg') }}"><link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<script>try{var t=localStorage.getItem('theme')||localStorage.getItem('pz-theme')||'light';if(t==='system')t=matchMedia('(prefers-color-scheme:light)').matches?'light':'dark';document.documentElement.dataset.theme=t}catch(e){}</script>
<link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-polish.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-redesign.css') }}?v={{ filemtime(public_path('css/pasada-redesign.css')) }}">
<link rel="stylesheet" href="{{ asset('css/pasada-modern.css') }}?v={{ filemtime(public_path('css/pasada-modern.css')) }}">
</head>
<body class="pasada psd-site">
<nav class="pub-nav pz-nav">
  <a href="{{ route('home') }}" class="pz-brand"><img src="{{ asset('images/logo.svg') }}" width="28" height="28" alt=""> PASADA</a>
  <div class="pub-nav-links">
    <a class="pz-link" href="{{ route('public.trips') }}">Trips</a><a class="pz-link" href="{{ route('public.routes') }}">Routes</a><a class="pz-link" href="{{ route('public.fleet') }}">Fleet</a>
    <a class="pz-link" href="{{ route('public.track') }}">Track</a><a class="pz-link" href="{{ route('public.help') }}">Help</a>
    <button class="pz-ico" onclick="var d=document.documentElement;d.dataset.theme=d.dataset.theme==='dark'?'light':'dark';localStorage.setItem('theme',d.dataset.theme);localStorage.setItem('pz-theme',d.dataset.theme)" aria-label="Toggle theme">◐ Theme</button>
    <button class="pz-ico" onclick="pasadaTogglePause()">Pause animations</button>
  </div>
</nav>
<main class="pub-wrap">@yield('content')</main>
<footer class="pub-footer">PASADA · BOOK. RIDE. TRACK. · Positions are driver-reported checkpoints, not GPS.</footer>
<script src="{{ asset('js/pasada-app.js') }}" defer></script>
</body></html>

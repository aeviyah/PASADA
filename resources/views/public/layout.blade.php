<!doctype html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>@yield('title', 'PASADA') · BOOK. RIDE. TRACK.</title>
<link rel="icon" href="{{ asset('images/favicon.svg') }}"><link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<script>try{var t=localStorage.getItem('theme')||localStorage.getItem('pz-theme')||'dark';if(t==='system')t=matchMedia('(prefers-color-scheme:light)').matches?'light':'dark';document.documentElement.dataset.theme=t}catch(e){}</script>
<link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
</head>
<body class="pasada">
<nav class="pub-nav glass" style="border-radius:0">
  <a href="{{ route('home') }}" class="btn" style="border:0;letter-spacing:.2em"><img src="{{ asset('images/logo.svg') }}" width="28" alt=""> PASADA</a>
  <div style="display:flex;gap:.4rem;flex-wrap:wrap">
    <a class="btn" href="{{ route('public.trips') }}">Trips</a><a class="btn" href="{{ route('public.routes') }}">Routes</a><a class="btn" href="{{ route('public.fleet') }}">Fleet</a>
    <a class="btn" href="{{ route('public.track') }}">Track</a><a class="btn" href="{{ route('public.help') }}">Help</a>
    <button class="btn" onclick="var d=document.documentElement;d.dataset.theme=d.dataset.theme==='dark'?'light':'dark';localStorage.setItem('theme',d.dataset.theme);localStorage.setItem('pz-theme',d.dataset.theme)" aria-label="Toggle theme">◐ Theme</button>
    <button class="btn" onclick="pasadaTogglePause()">Pause animations</button>
  </div>
</nav>
<main class="pub-wrap">@yield('content')</main>
<footer class="pub-wrap" style="color:var(--muted);font-size:.85rem">PASADA · BOOK. RIDE. TRACK. · Positions are driver-reported checkpoints, not GPS.</footer>
<script src="{{ asset('js/pasada-app.js') }}" defer></script>
</body></html>

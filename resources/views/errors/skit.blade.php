@php
    $code = $code ?? '500';
    [$title, $text] = __('pasada.err.'.$code);
    try { $user = auth()->user(); } catch (\Throwable $e) { $user = null; }
    $dash = $user ? url('/'.match ($user->role?->value ?? 'passenger') { 'admin', 'auditor' => 'admin', 'driver' => 'driver', default => 'passenger' }) : null;
    $roleName = $user ? ($user->role?->value ?? 'passenger') : null;
    $panel = $user ? match ($roleName) { 'admin', 'auditor' => 'admin', 'driver' => 'driver', default => 'passenger' } : null;
    $retry = in_array($code, ['419', '429', '500', '503', '422'], true);
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() === 'fil' ? 'fil' : 'en' }}" data-theme="{{ ($_COOKIE['pasada_theme'] ?? 'light') === 'dark' ? 'dark' : 'light' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>{{ $code }} · {{ $title }} | PASADA</title>
<link rel="icon" href="{{ asset('images/favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-blue.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-glass.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-polish.css') }}">
<link rel="stylesheet" href="{{ asset('css/pasada-redesign.css') }}">
<script src="{{ asset('js/pasada-prefs.js') }}"></script>
</head>
<body style="margin:0">
<main class="pb-err" role="main">
    <section class="pb-card pb-err-box">
        <div class="pb-err-code" aria-hidden="true">{{ $code }}</div>
        <h1 style="margin:.4rem 0">{{ $code }} – {{ $title }}</h1>
        <p style="color:var(--pb-muted)">{{ $text }}</p>
        @if($code === '403' && $user)
            <p style="color:var(--pb-muted)">You are signed in as <strong>{{ $user->name }}</strong> ({{ $roleName }}). This page belongs to another role. Open your own dashboard, or sign out and sign in with the right account.</p>
        @endif
        <div class="pb-err-actions">
            <a class="pb-btn ghost" href="javascript:history.back()">{{ __('pasada.err.back') }}</a>
            @if($retry)<a class="pb-btn ghost" href="javascript:location.reload()">{{ __('pasada.err.retry') }}</a>@endif
            @if($dash)<a class="pb-btn" href="{{ $dash }}">{{ __('pasada.err.dashboard') }}</a>@endif
            <a class="pb-btn {{ $dash ? 'ghost' : '' }}" href="{{ route('home') }}">{{ __('pasada.err.home') }}</a>
            @if($code === '403' && $user && \Illuminate\Support\Facades\Route::has('filament.'.$panel.'.auth.logout'))
                <form method="POST" action="{{ route('filament.'.$panel.'.auth.logout') }}" style="display:inline">@csrf<button type="submit" class="pb-btn ghost">Sign out</button></form>
            @endif
        </div>
    </section>
</main>
</body></html>

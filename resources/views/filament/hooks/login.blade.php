@php $portal = request()->is('driver*') ? 'driver' : (request()->is('admin*') ? 'admin' : 'passenger'); @endphp
<div class="pb-auth-tools">
    <a href="{{ route('home') }}">&larr; {{ __('pasada.auth.back') }}</a>
    <span>
        <button type="button" class="pb-icon" data-theme-toggle aria-label="{{ __('pasada.theme_toggle') }}">◐</button>
        <a class="pb-icon" style="display:inline-grid;place-items:center" href="{{ route('lang', app()->getLocale() === 'fil' ? 'en' : 'fil') }}" aria-label="{{ __('pasada.lang_toggle') }}">{{ app()->getLocale() === 'fil' ? 'EN' : 'FIL' }}</a>
    </span>
</div>
<nav class="pb-roles" aria-label="{{ __('pasada.auth.choose_role') }}">
    @foreach(['passenger', 'driver', 'admin'] as $role)
        <a class="pb-role" href="{{ url("/{$role}/login") }}" @if($portal === $role) aria-current="true" @endif>
            <img src="{{ asset("img/roles/{$role}.svg") }}?v={{ filemtime(public_path("img/roles/{$role}.svg")) }}" alt="" width="72" height="72" loading="lazy">
            <span>{{ __("pasada.auth.{$role}") }}</span>
        </a>
    @endforeach
</nav>
<aside class="pb-auth-story" aria-label="{{ app()->getLocale() === 'fil' ? 'PASADA · Mobilidad sa riles' : 'PASADA rail mobility' }}">
    <span class="pb-auth-story-kicker">{{ app()->getLocale() === 'fil' ? 'PASADA · MOBILIDAD SA RILES' : 'PASADA · RAIL MOBILITY' }}</span>
    <p>{{ app()->getLocale() === 'fil' ? 'Mas malinaw na biyahe sa bawat sakay sa lungsod.' : 'Move through the city with a clearer view of every ride.' }}</p>
    <div class="pb-auth-route" aria-hidden="true">
        <i></i><span></span><i></i><span></span><i></i>
    </div>
    <small>{{ app()->getLocale() === 'fil' ? 'Planuhin ang biyahe · Sumakay nang panatag · Subaybayan ang ruta' : 'Plan your trip · Board with confidence · Track your journey' }}</small>
</aside>

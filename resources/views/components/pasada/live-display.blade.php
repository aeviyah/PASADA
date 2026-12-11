@props(['slides' => [], 'compact' => false])
@php
    $i18n = [
        'avail' => __('pasada.avail'), 'dir' => __('pasada.dir'), 'status' => __('pasada.status'),
        'from' => __('pasada.hall.from'), 'destination' => __('pasada.hall.destination'), 'direction' => __('pasada.hall.direction'),
        'driver' => __('pasada.hall.driver'), 'departs' => __('pasada.hall.departs'), 'trip_status' => __('pasada.hall.trip_status'),
        'capacity' => __('pasada.hall.capacity'), 'occupied' => __('pasada.hall.occupied'), 'slots' => __('pasada.hall.slots'),
        'pause' => __('pasada.hall.pause'), 'play' => __('pasada.hall.play'), 'sound_on' => __('pasada.hall.sound_on'),
        'sound_off' => __('pasada.hall.sound_off'), 'updated' => __('pasada.hall.updated'), 'offline' => __('pasada.hall.offline'),
        'locale' => app()->getLocale() === 'fil' ? 'fil-PH' : 'en-PH',
    ];
@endphp
<section class="pb-ld" data-live-display data-src="{{ route('public.station.data') }}" data-initial='@json($slides)' data-i18n='@json($i18n)' aria-roledescription="carousel" aria-label="{{ __('pasada.hall.region') }}">
    <div class="pb-ld-stage">
        <div class="pb-ld-sky"></div><div class="pb-ld-skyline"></div>
        <div class="pb-ld-track"><div class="pb-ld-rail"></div><div class="pb-ld-ties"></div></div>
        <button type="button" class="pb-driver" data-driver aria-pressed="false" aria-label="{{ __('pasada.hall.driver_card') }}">
            <span class="pb-driver-in">
                <span class="pb-driver-f"><span class="pb-driver-av" data-d-av>?</span><small>{{ __('pasada.hall.driver') }}</small><b data-d-name>&mdash;</b></span>
                <span class="pb-driver-b"><small>ID</small><b data-d-code>&mdash;</b><small data-d-skit></small><small data-d-route></small></span>
            </span>
        </button>
        <button type="button" class="pb-ld-trolley" data-zoom aria-label="{{ __('pasada.hall.zoom') }}"><x-pasada.skit running /></button>
        <span class="pb-ld-hint">{{ __('pasada.hall.hint') }}</span>
        <div class="pb-ld-panes" aria-live="off"></div>
        <div class="pb-ld-empty" @if(count($slides)) hidden @endif><p>{{ __('pasada.hall.none') }}</p></div>
    </div>
    <div class="pb-ld-bar">
        <button type="button" class="pb-icon" data-nav="-1" aria-label="{{ __('pasada.hall.prev') }}">&larr;</button>
        <button type="button" class="pb-icon" data-nav="1" aria-label="{{ __('pasada.hall.next') }}">&rarr;</button>
        <div class="pb-ld-dots" role="group"></div>
        <span class="sp"></span>
        <button type="button" class="pb-btn ghost" data-play></button>
        <button type="button" class="pb-btn ghost" data-sound aria-pressed="false"></button>
    </div>
    <p class="pb-ld-note"><span data-stamp></span></p>
    <p class="sr-only" data-live role="status" aria-live="polite" style="position:absolute;left:-9999px"></p>
    <noscript><ul>@foreach($slides as $s)<li>{{ $s['skit'] }} → {{ $s['destination'] }} · {{ $s['available'] }}/{{ $s['capacity'] }}</li>@endforeach</ul></noscript>
</section>

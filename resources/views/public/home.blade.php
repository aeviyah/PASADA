<x-pasada.layout :title="__('pasada.home.page_title')">
    <section class="pz-hero">
        <div>
            <span class="pz-eyebrow rv"><i></i> {{ __('pasada.home.eyebrow') }}</span>
            <h1 class="pz-h1 rv"><span>Book.</span><span>Ride.</span><span class="r">Track.</span></h1>
            <p class="pz-lead rv">{{ __('pasada.home.hero_lead') }}</p>
            <div class="pz-cta rv">
                <a class="pz-btn lg" href="{{ url('/passenger/register') }}">{{ __('pasada.book_trip') }}</a>
                <a class="pz-btn ghost lg" href="{{ route('public.trips') }}">{{ __('pasada.see_departures') }}</a>
                <a class="pz-btn ghost lg" href="{{ route('public.track') }}">{{ __('pasada.track_booking') }}</a>
            </div>
            <div class="pz-stats">
                <div class="pz-stat pz-glass pz-spot rv"><b data-count="{{ $inService }}">0</b><span>{{ __('pasada.home.stats.skits') }}</span></div>
                <div class="pz-stat pz-glass pz-spot rv"><b data-count="{{ $ridersToday }}">0</b><span>{{ __('pasada.home.stats.riders') }}</span></div>
                <div class="pz-stat pz-glass pz-spot rv"><b @if($fareFrom) data-count="{{ number_format($fareFrom, 2, '.', '') }}" data-prefix="&#8369;" @endif>{{ $fareFrom ? '' : '-' }}</b><span>{{ __('pasada.home.stats.fare_from') }}</span></div>
                <div class="pz-stat pz-glass pz-spot rv"><b>{{ $trips->first()?->departs_at->translatedFormat('g:i A') ?? '-' }}</b><span>{{ __('pasada.home.stats.next_departure') }}</span></div>
            </div>
        </div>

        <aside class="pz-portal pz-glass pz-spot pz-tilt rv" aria-labelledby="pz-portal-h">
            <div class="pz-portal-transit" aria-hidden="true">
                <span><x-pasada.skit running lights label="PASADA trolley" /></span>
            </div>
            <h2 id="pz-portal-h">{{ __('pasada.home.portal.title') }}</h2>
            <p class="sub">{{ __('pasada.home.portal.lead') }}</p>
            <div data-tabs>
                <div class="pz-tabs" role="tablist" aria-label="{{ __('pasada.auth.choose_role') }}">
                    <button type="button" role="tab" aria-selected="true"><img class="role-avatar" src="{{ asset('img/roles/passenger.svg') }}?v={{ filemtime(public_path('img/roles/passenger.svg')) }}" alt="" loading="lazy"> {{ __('pasada.auth.passenger') }}</button>
                    <button type="button" role="tab" aria-selected="false"><img class="role-avatar" src="{{ asset('img/roles/driver.svg') }}?v={{ filemtime(public_path('img/roles/driver.svg')) }}" alt="" loading="lazy"> {{ __('pasada.auth.driver') }}</button>
                    <button type="button" role="tab" aria-selected="false"><img class="role-avatar" src="{{ asset('img/roles/admin.svg') }}?v={{ filemtime(public_path('img/roles/admin.svg')) }}" alt="" loading="lazy"> {{ __('pasada.auth.admin') }}</button>
                </div>
                <div class="pz-pane is-on" role="tabpanel">
                    <ul>@foreach(__('pasada.home.portal.passenger_points') as $point)<li>{{ $point }}</li>@endforeach</ul>
                    <a class="pz-btn lg" href="{{ url('/passenger/login') }}">{{ __('pasada.home.portal.login.passenger') }}</a>
                    <p class="pz-foot">{{ __('pasada.home.portal.register_prompt') }} <a href="{{ url('/passenger/register') }}">{{ __('pasada.home.portal.register') }}</a></p>
                </div>
                <div class="pz-pane" role="tabpanel">
                    <ul>@foreach(__('pasada.home.portal.driver_points') as $point)<li>{{ $point }}</li>@endforeach</ul>
                    <a class="pz-btn lg" href="{{ url('/driver/login') }}">{{ __('pasada.home.portal.login.driver') }}</a>
                    <p class="pz-foot">{{ __('pasada.home.portal.driver_note') }}</p>
                </div>
                <div class="pz-pane" role="tabpanel">
                    <ul>@foreach(__('pasada.home.portal.admin_points') as $point)<li>{{ $point }}</li>@endforeach</ul>
                    <a class="pz-btn lg" href="{{ url('/admin/login') }}">{{ __('pasada.home.portal.login.admin') }}</a>
                    <p class="pz-foot">{{ __('pasada.home.portal.admin_note') }}</p>
                </div>
            </div>
        </aside>
    </section>

    <div class="pz-ticker" aria-hidden="true"><div>@for($i = 0; $i < 8; $i++)<span>Book</span><span>Ride</span><span>Track</span>@endfor</div></div>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.home.services.tag') }}</span><h2>{{ __('pasada.home.services.title') }}</h2><p>{{ __('pasada.home.services.lead') }}</p></div>
        <div class="pz-grid4">
            <a class="pz-card pz-glass pz-spot rv" href="{{ route('public.trips') }}"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z"/><path d="M14 6v12" stroke-dasharray="2 3"/></svg></span><h3>{{ __('pasada.home.services.book.title') }}</h3><p>{{ __('pasada.home.services.book.body') }}</p><span class="go">{{ __('pasada.home.services.book.link') }} &rarr;</span></a>
            <a class="pz-card pz-glass pz-spot rv" href="{{ route('public.verify') }}"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3M21 14v7h-4M14 21h.01"/></svg></span><h3>{{ __('pasada.home.services.ticket.title') }}</h3><p>{{ __('pasada.home.services.ticket.body') }}</p><span class="go">{{ __('pasada.home.services.ticket.link') }} &rarr;</span></a>
            <a class="pz-card pz-glass pz-spot rv" href="{{ route('public.track') }}"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><h3>{{ __('pasada.home.services.tracking.title') }}</h3><p>{{ __('pasada.home.services.tracking.body') }}</p><span class="go">{{ __('pasada.home.services.tracking.link') }} &rarr;</span></a>
            <a class="pz-card pz-glass pz-spot rv" href="{{ route('public.help') }}"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg></span><h3>{{ __('pasada.home.services.help.title') }}</h3><p>{{ __('pasada.home.services.help.body') }}</p><span class="go">{{ __('pasada.home.services.help.link') }} &rarr;</span></a>
        </div>
    </section>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.departures.tag') }}</span><h2>{{ __('pasada.departures.title') }}</h2><p>{{ __('pasada.departures.lead') }}</p></div>
        @include('public.trip-table', ['trips' => $trips])
        <p style="margin:1rem 0 0"><a class="pz-btn ghost" href="{{ route('public.trips') }}">{{ __('pasada.departures.all') }}</a></p>
        <div class="pz-two" style="margin-top:1.4rem">
            @foreach($routes as $route)
                <article class="pz-route pz-glass pz-spot rv" data-pz-route data-base="{{ $route->fareRule?->base_fare ?? 0 }}" data-per="{{ $route->fareRule?->per_station ?? 0 }}">
                    <h3>{{ $route->name }}</h3><p>{{ __('pasada.home.routes.stations', ['count' => $route->stations->count()]) }}</p>
                    <div class="pz-line"><i></i>@foreach($route->stations as $st)<button type="button" class="pz-st" data-name="{{ $st->name }}" data-seq="{{ $loop->iteration }}" data-min="{{ $st->pivot->minutes_from_start }}" data-landmark="{{ $st->landmark }}" aria-label="{{ __('pasada.public_pages.routes.stop', ['name' => $st->name, 'number' => $loop->iteration]) }}"><b></b><span>{{ $st->name }}</span></button>@endforeach</div>
                    <div class="pz-stinfo" data-info hidden aria-live="polite"></div>
                </article>
            @endforeach
            @if($routes->isEmpty())<p class="pz-glass pz-empty">{{ __('pasada.home.routes.empty') }}</p>@endif
        </div>
    </section>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.station') }}</span><h2>{{ __('pasada.hall.title') }}</h2><p>{{ __('pasada.hall.lead') }}</p></div>
        <x-pasada.live-display :slides="$slides" />
        <p><a class="pz-btn ghost" href="{{ route('public.station') }}">{{ __('pasada.station') }} &rarr;</a></p>
    </section>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.home.steps.tag') }}</span><h2>{{ __('pasada.home.steps.title') }}</h2></div>
        <ol class="pz-steps" style="padding:0;margin:0">
            <li class="pz-glass pz-spot rv"><span class="pz-step-number" aria-hidden="true">01</span><b class="pz-step-title">{{ __('pasada.home.steps.register.title') }}</b><span class="pz-step-copy">{{ __('pasada.home.steps.register.body') }}</span></li>
            <li class="pz-glass pz-spot rv"><span class="pz-step-number" aria-hidden="true">02</span><b class="pz-step-title">{{ __('pasada.home.steps.book.title') }}</b><span class="pz-step-copy">{{ __('pasada.home.steps.book.body') }}</span></li>
            <li class="pz-glass pz-spot rv"><span class="pz-step-number" aria-hidden="true">03</span><b class="pz-step-title">{{ __('pasada.home.steps.board.title') }}</b><span class="pz-step-copy">{{ __('pasada.home.steps.board.body') }}</span></li>
            <li class="pz-glass pz-spot rv"><span class="pz-step-number" aria-hidden="true">04</span><b class="pz-step-title">{{ __('pasada.home.steps.track.title') }}</b><span class="pz-step-copy">{{ __('pasada.home.steps.track.body') }}</span></li>
        </ol>
    </section>

    @if($announcement)
    <section class="pz-sec"><div class="pz-notice pz-glass rv"><div><span class="pz-tag">{{ __('pasada.home.advisory') }}</span><h3 style="margin-top:10px">{{ $announcement->title }}</h3><p>{{ $announcement->body }}</p></div></div></section>
    @endif

    <section class="pz-sec">
        <div class="pz-cta-band rv">
            <div><h2>{{ __('pasada.home.cta.title') }}</h2><p>{{ __('pasada.home.cta.body') }}</p></div>
            <div class="pz-cta"><a class="pz-btn ghost lg" style="background:#fff;color:#294B75!important" href="{{ url('/passenger/register') }}">{{ __('pasada.home.cta.create') }}</a><a class="pz-btn ghost lg" href="{{ route('public.fleet') }}">{{ __('pasada.home.cta.fleet') }}</a></div>
        </div>
    </section>
    <script src="{{ asset('js/pasada-live-display.js') }}" defer></script>
</x-pasada.layout>

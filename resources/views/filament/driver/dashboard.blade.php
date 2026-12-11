<x-filament-panels::page>
    <div class="pasada-driver-dashboard">
        <section class="driver-next-trip">
            <div class="driver-next-copy">
                <span class="driver-overline">Next assignment</span>
                <h2>{{ $next ? $next->route->name : 'You are all caught up' }}</h2>
                @if($next)
                    <p>{{ $next->reference }} <span aria-hidden="true">·</span> {{ $next->departs_at->format('M d, g:i A') }}</p>
                    <span class="driver-trip-status">{{ $next->status->getLabel() }}</span>
                @else
                    <p>No upcoming trip is assigned right now.</p>
                @endif
            </div>
            @if($next)
                <div class="driver-next-actions">
                    <x-filament::button tag="a" size="xl" :href="\App\Filament\Driver\Pages\Manifest::getUrl(['trip' => $next->id])">Scan and board</x-filament::button>
                    <x-filament::button tag="a" size="xl" color="gray" :href="\App\Filament\Driver\Resources\MyTripResource::getUrl()">Trip controls</x-filament::button>
                </div>
            @endif
        </section>

        <div class="driver-kpi-grid">
            <article class="driver-kpi-card"><span>Trips today</span><strong>{{ $today }}</strong></article>
            <article class="driver-kpi-card"><span>Trips completed</span><strong>{{ $completed }}</strong></article>
            <article class="driver-kpi-card"><span>Unpaid earnings</span><strong>₱{{ number_format($unpaid, 2) }}</strong></article>
        </div>

        <section class="driver-map-panel">
            <x-pasada.route-map :trips="$mapTrips" title="My route map" description="Your assigned routes and latest reported checkpoint" />
        </section>
    </div>
</x-filament-panels::page>

<x-filament-panels::page>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px">
        <x-filament::section heading="Trips today"><strong style="font-size:2rem">{{ $today }}</strong></x-filament::section>
        <x-filament::section heading="Trips completed"><strong style="font-size:2rem">{{ $completed }}</strong></x-filament::section>
        <x-filament::section heading="Unpaid earnings"><strong style="font-size:2rem">₱{{ number_format($unpaid, 2) }}</strong></x-filament::section>
    </div>
    <x-pasada.route-map :trips="$mapTrips" title="My route map" description="Your assigned routes and latest reported checkpoint" />
    <x-filament::section heading="Next trip">
        @if($next)
            <p>{{ $next->reference }} &middot; {{ $next->route->name }} &middot; {{ $next->departs_at->format('M d, g:i A') }} &middot; {{ $next->status->getLabel() }}</p>
            <x-filament::button tag="a" size="xl" :href="\App\Filament\Driver\Pages\Manifest::getUrl(['trip' => $next->id])">Scan and board</x-filament::button>
            <x-filament::button tag="a" size="xl" color="gray" :href="\App\Filament\Driver\Resources\MyTripResource::getUrl()">Trip controls</x-filament::button>
        @else
            <p>No upcoming trip assigned.</p>
        @endif
    </x-filament::section>
</x-filament-panels::page>

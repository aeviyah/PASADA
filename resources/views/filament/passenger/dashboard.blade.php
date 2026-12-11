<x-filament-panels::page>
    <div class="pasada-passenger-dashboard">
        <section class="passenger-welcome-panel">
            <div>
                <span class="passenger-overline">Your travel overview</span>
                <h2>Good to see you, {{ auth()->user()->name }}</h2>
                <p>Your bookings, tickets, and trip progress in one place.</p>
            </div>
            <div class="passenger-summary-stats">
                <div><strong>{{ $active }}</strong><span>Active bookings</span></div>
                <div><strong>{{ $trips }}</strong><span>Completed trips</span></div>
            </div>
        </section>

        <div class="pd-grid">
            {{-- Keep the skit viewer interaction and its trip facts available. --}}
            <section class="fi-section pd-skit" x-data="{ open() { if (window.PasadaViewer) PasadaViewer({ title: 'Your PASADA skit', sub: 'Tap, drag or use the arrows to rotate', svg: this.$refs.skit.querySelector('svg').outerHTML, capacity: 12, occupied: {{ (int) $active }}, trigger: this.$el, facts: [['Active bookings', '{{ $active }}'], ['Completed trips', '{{ $trips }}']] }) } }" @click="open()" title="Tap to zoom and rotate">
                <div class="passenger-skit-heading"><span>Your ride</span><small>Tap to explore</small></div>
                <div x-ref="skit"><x-pasada.skit running /></div>
                <small class="passenger-skit-hint">Tap the skit to zoom in and rotate it</small>
            </section>

            {{-- Keep the map and its existing full-screen controls. --}}
            <section class="passenger-map-panel">
                <x-pasada.route-map :trips="$mapTrips" title="My journey map" description="Routes connected to your active bookings" />
            </section>
        </div>

        @if($announcement)
            <x-filament::section :heading="$announcement->title">{{ $announcement->body }}</x-filament::section>
        @endif
    </div>
</x-filament-panels::page>

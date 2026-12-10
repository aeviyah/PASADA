<x-filament-panels::page>
    <div class="pd-grid">
        {{-- left: the running skit + quick numbers (tap the skit for the 360 view) --}}
        <section class="fi-section pd-skit" x-data="{ open() { if (window.PasadaViewer) PasadaViewer({ title: 'Your PASADA skit', sub: 'Tap, drag or use the arrows to rotate', svg: this.$refs.skit.querySelector('svg').outerHTML, capacity: 12, occupied: {{ (int) $active }}, trigger: this.$el, facts: [['Active bookings', '{{ $active }}'], ['Completed trips', '{{ $trips }}']] }) } }" @click="open()" title="Tap to zoom and rotate">
            <div x-ref="skit"><x-pasada.skit running /></div>
            <div class="pd-stats">
                <div class="pd-stat"><b>{{ $active }}</b><span>Active bookings</span></div>
                <div class="pd-stat"><b>{{ $trips }}</b><span>Completed trips</span></div>
            </div>
            <small style="color:var(--gl-muted)">Tap the skit to zoom in and rotate it</small>
        </section>

        {{-- right: map (full-screen button inside) --}}
        <x-pasada.route-map :trips="$mapTrips" title="My journey map" description="Routes connected to your active bookings" />
    </div>

    @if($announcement)
        <x-filament::section :heading="$announcement->title">{{ $announcement->body }}</x-filament::section>
    @endif
</x-filament-panels::page>

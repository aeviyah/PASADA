@props(['trips' => [], 'title' => 'Live route map', 'description' => 'Route stops and reported skit checkpoints'])
@php($mapId = 'psd-map-'.\Illuminate\Support\Str::uuid())
<div class="psd-map-wrap">
<section class="psd-map-card">
    <div class="psd-map-heading"><div><h2>{{ $title }}</h2><p>{{ $description }}</p></div><span class="psd-map-live"><i></i> Checkpoint-based</span></div>
    <div wire:ignore id="{{ $mapId }}" class="psd-route-map" data-trips="{{ json_encode($trips, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"></div>
    <p class="psd-map-note">Route Preview: markers use station coordinates saved by the admin. Skit positions update when drivers report checkpoints; this is not continuous GPS tracking.</p>
</section>

</div>

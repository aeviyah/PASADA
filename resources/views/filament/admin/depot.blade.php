<x-filament-widgets::widget>
  <x-filament::section heading="Rail Depot Control Room" icon="heroicon-o-building-office-2">
    <div x-data="{ sel: null, go(d) { $refs.rail.scrollBy({ left: d * 260, behavior: 'smooth' }) } }">
      <div style="display:flex;gap:.5rem;justify-content:flex-end;margin-bottom:.5rem">
        <button type="button" class="dp-arrow" @click="go(-1)" aria-label="Previous skits">&#9664;</button>
        <button type="button" class="dp-arrow" @click="go(1)" aria-label="Next skits">&#9654;</button>
      </div>
      <div x-ref="rail" class="dp-rail" tabindex="0" aria-label="All skits, scroll sideways">
        @foreach($skits as $s)
          @php $look = $s->look(); $on = in_array($s->status, [\App\Enums\TrolleyStatus::Active, \App\Enums\TrolleyStatus::InService], true); @endphp
          <button type="button" class="dp-item {{ $on ? 'is-operational' : 'is-inactive' }}" :class="sel === {{ $s->id }} && 'is-sel'" @click="sel = sel === {{ $s->id }} ? null : {{ $s->id }}">
            <span class="dp-item-top"><span class="dp-unit-label">{{ app()->getLocale() === 'fil' ? 'YUNIT NG FLEET' : 'FLEET UNIT' }}</span><span class="dp-badge"><i aria-hidden="true"></i>{{ $s->status->getLabel() }}</span></span>
            <span class="dp-vehicle-visual"><x-pasada.skit :config="$look" :lights="$on" :running="$on" :label="$s->code" /></span>
            <strong class="dp-code">{{ $s->code }}</strong>
            <span class="dp-metrics">
              <span><small>{{ app()->getLocale() === 'fil' ? 'UPUAN' : 'SEATS' }}</small><b>{{ $s->capacity }}</b></span>
              <span><small>{{ app()->getLocale() === 'fil' ? 'BIYAHE NGAYON' : 'TRIPS TODAY' }}</small><b>{{ $s->trips_today }}</b></span>
            </span>
            <span class="dp-driver"><span class="dp-driver-dot" aria-hidden="true"></span>{{ $s->driver?->code ?? (app()->getLocale() === 'fil' ? 'Walang nakatalagang driver' : 'No driver assigned') }}</span>
          </button>
        @endforeach
      </div>
      @foreach($skits as $s)
        <div x-show="sel === {{ $s->id }}" x-cloak class="dp-info">
          <b>{{ $s->code }}</b> &middot; plate {{ $s->plate }} &middot; {{ $s->capacity }} seats &middot; trips today: {{ $s->trips_today }} &middot; driver: {{ $s->driver?->code ?? 'unassigned' }}
        </div>
      @endforeach
    </div>
  </x-filament::section>
</x-filament-widgets::widget>

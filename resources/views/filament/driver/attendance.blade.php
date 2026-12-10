<x-filament-panels::page>
  <div class="glass">
    @if($o = $this->open())<p>Clocked in since {{ $o->time_in->format('h:i A') }}</p><button class="btn primary" style="min-height:56px" wire:click="clockOut">Clock out</button>
    @else<p>You are not clocked in.</p><button class="btn primary" style="min-height:56px" wire:click="clockIn">Clock in</button>@endif
  </div>
  <div class="glass"><h3>Recent attendance</h3>
    @foreach($this->history() as $a)<div>{{ $a->time_in->format('M d h:i A') }} → {{ $a->time_out?->format('h:i A') ?? 'open' }} ({{ $a->hours() }} h)</div>@endforeach
  </div>
</x-filament-panels::page>

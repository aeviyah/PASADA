<x-filament-panels::page>
  <div class="driver-attendance-page">
    <section class="attendance-clock-panel">
      <div>
        <span class="attendance-overline">Today's shift</span>
        @if($o = $this->open())
          <h2>You're clocked in</h2>
          <p>Started at {{ $o->time_in->format('h:i A') }}</p>
          <button class="btn primary attendance-action" wire:click="clockOut">Clock out</button>
        @else
          <h2>Ready to start?</h2>
          <p>Clock in when you begin your shift.</p>
          <button class="btn primary attendance-action" wire:click="clockIn">Clock in</button>
        @endif
      </div>
      <div class="attendance-clock-mark" aria-hidden="true">{{ $o ? 'ON' : 'OFF' }}</div>
    </section>
    <section class="attendance-history-panel">
      <div class="attendance-history-heading"><span class="attendance-overline">Shift log</span><h2>Recent attendance</h2></div>
      <div class="attendance-history-list">
        @forelse($this->history() as $a)
          <article><time>{{ $a->time_in->format('M d') }}</time><div><strong>{{ $a->time_in->format('h:i A') }} <span aria-hidden="true">→</span> {{ $a->time_out?->format('h:i A') ?? 'Still open' }}</strong><small>{{ $a->hours() }} hours</small></div></article>
        @empty
          <p>No recent shifts to show.</p>
        @endforelse
      </div>
    </section>
  </div>
</x-filament-panels::page>

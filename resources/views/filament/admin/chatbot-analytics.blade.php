<x-filament-panels::page>
  <div class="glass"><h3>Top questions</h3>@forelse($this->top() as $r)<div>{{ $r->c }}× {{ $r->prompt }}</div>@empty<p>No data yet.</p>@endforelse</div>
  <div class="glass"><h3>Unanswered (add them to Chatbot FAQ)</h3>@forelse($this->unanswered() as $r)<div>{{ $r->c }}× {{ $r->prompt }}</div>@empty<p>None.</p>@endforelse</div>
</x-filament-panels::page>

<x-filament-panels::page>
  <div class="glass" style="display:flex;gap:1rem;align-items:center"><x-pasada.skit :running="true" :size="160" /><p>Pick a trip and press <b>Book</b>. Full trips cannot be booked. Fares are calculated automatically.</p></div>
  {{ $this->table }}
</x-filament-panels::page>

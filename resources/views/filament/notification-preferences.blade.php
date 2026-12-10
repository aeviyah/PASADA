<x-filament-panels::page>
  <form wire:submit.prevent="save" class="glass">
    <table class="pub"><tr><th>Event</th><th>In-app</th><th>Email (queued)</th></tr>
    @foreach($this->events() as $key => $label)
      <tr><td>{{ $label }}</td><td><input type="checkbox" wire:model="prefs.{{ $key }}.in_app" aria-label="{{ $label }} in-app"></td><td><input type="checkbox" wire:model="prefs.{{ $key }}.email" aria-label="{{ $label }} email"></td></tr>
    @endforeach</table>
    <button class="btn primary" type="submit" style="margin-top:1rem">Save</button>
  </form>
</x-filament-panels::page>

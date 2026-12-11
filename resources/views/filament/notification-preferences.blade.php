<x-filament-panels::page>
  <form wire:submit.prevent="save" class="glass notification-preferences-form">
    <div class="notification-table-scroll">
    <table class="pub notification-preferences-table"><thead><tr><th scope="col">Event</th><th scope="col">In-app</th><th scope="col">Email (queued)</th></tr></thead><tbody>
    @foreach($this->events() as $key => $label)
      <tr><th scope="row">{{ $label }}</th><td><input type="checkbox" wire:model="prefs.{{ $key }}.in_app" aria-label="{{ $label }} in-app" aria-invalid="{{ $errors->has("prefs.{$key}.in_app") ? 'true' : 'false' }}">@error("prefs.{$key}.in_app")<small class="pz-field-error" role="alert">{{ $message }}</small>@enderror</td><td><input type="checkbox" wire:model="prefs.{{ $key }}.email" aria-label="{{ $label }} email" aria-invalid="{{ $errors->has("prefs.{$key}.email") ? 'true' : 'false' }}">@error("prefs.{$key}.email")<small class="pz-field-error" role="alert">{{ $message }}</small>@enderror</td></tr>
    @endforeach
    </tbody></table>
    </div>
    <button class="btn primary" type="submit">Save preferences</button>
  </form>
</x-filament-panels::page>

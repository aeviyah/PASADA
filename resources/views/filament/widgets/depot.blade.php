<x-filament-widgets::widget>
    <x-filament::section heading="Rail Depot">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px">
            @forelse($trolleys as $trolley)
                <div class="psd-turn" tabindex="0">
                    <x-pasada.skit :config="$trolley->liveAppearance?->config ?? []"
                        :running="$trolley->status->value === 'in_service'"
                        :lights="in_array($trolley->status->value, ['active', 'in_service'])"
                        :label="$trolley->code" />
                    <strong>{{ $trolley->code }}</strong> &middot; {{ $trolley->status->getLabel() }}<br>
                    <small>{{ $trolley->driver?->user->name ?? 'No driver' }} &middot; {{ $trolley->trips_today }} trip(s) today</small>
                </div>
            @empty
                <p>No skits yet.</p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

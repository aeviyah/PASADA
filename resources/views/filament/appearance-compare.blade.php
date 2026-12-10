<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px">
    <figure>
        <figcaption>Current live look</figcaption>
        <x-pasada.skit :config="$record->trolley->liveAppearance?->config ?? []" />
    </figure>
    <figure>
        <figcaption>Version {{ $record->version }} ({{ $record->status->getLabel() }})</figcaption>
        <x-pasada.skit :config="$record->config" />
    </figure>
</div>

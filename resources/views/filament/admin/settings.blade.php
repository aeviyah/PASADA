<x-filament-panels::page>
    <div class="pasada-settings-page">
        <section class="settings-intro-panel">
            <span class="settings-overline">Workspace configuration</span>
            <h2>Keep operations consistent</h2>
            <p>Update the details and timing rules used throughout PASADA.</p>
        </section>
        <x-filament::section heading="General settings" description="These values are used for booking, cancellation, and printed documents.">
            <form wire:submit="save" class="settings-form">
                {{ $this->form }}
                <div class="settings-form-actions">
                    <x-filament::button type="submit">Save settings</x-filament::button>
                </div>
            </form>
        </x-filament::section>
    </div>
</x-filament-panels::page>

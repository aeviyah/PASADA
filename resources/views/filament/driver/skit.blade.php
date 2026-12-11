<x-filament-panels::page>
    @if(! $trolley)
        <x-filament::section>No skit is assigned to you yet. Ask the admin.</x-filament::section>
    @else
        <x-filament::section :heading="$trolley->code.' live preview'" class="driver-skit-preview-section">
            <div x-data="{ zoom: 1, angle: 0, lights: true }">
                <div class="driver-skit-preview" :style="`transform: perspective(800px) rotateY(${angle}deg) scale(${zoom})`">
                    <div :style="lights ? '' : 'filter: brightness(.6)'">
                        <x-pasada.skit :config="$data" />
                    </div>
                </div>
                <div class="driver-skit-controls"><label>Rotate <input type="range" min="-60" max="60" x-model="angle"></label>
                <label>Zoom <input type="range" min="0.6" max="1.4" step="0.1" x-model="zoom"></label>
                <label class="driver-skit-lights"><input type="checkbox" x-model="lights"> Lights</label></div>
            </div>
        </x-filament::section>
        <x-filament::section>
            {{ $this->form }}
            <div style="display:flex;gap:8px;margin-top:16px">
                <x-filament::button color="gray" wire:click="save(false)">Save draft</x-filament::button>
                <x-filament::button wire:click="save(true)">Submit for approval</x-filament::button>
            </div>
        </x-filament::section>
        <x-filament::section heading="Recent versions">
            @forelse($versions as $version)
                <p>Version {{ $version->version }}: {{ $version->status->getLabel() }} {{ $version->reason }}</p>
            @empty
                <p>No saved versions yet.</p>
            @endforelse
        </x-filament::section>
    @endif
</x-filament-panels::page>

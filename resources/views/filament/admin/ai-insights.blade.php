<x-filament-panels::page>

    <x-filament::section
        heading="What the numbers say"
        description="Rule-based analysis of PASADA operational data (last 30 days)."
    >
        <ul class="list-disc space-y-2 pl-5">
            @forelse ($findings as $line)
                <li>{{ $line }}</li>
            @empty
                <li>No insights are available yet.</li>
            @endforelse
        </ul>

        <div class="mt-4 flex flex-wrap gap-2">
            <x-filament::button wire:click="generate" icon="heroicon-o-arrow-path">Refresh</x-filament::button>
            <x-filament::button color="gray" wire:click="export('pdf')">PDF</x-filament::button>
            <x-filament::button color="gray" wire:click="export('docx')">Word</x-filament::button>
            <x-filament::button color="gray" wire:click="export('xlsx')">Excel</x-filament::button>
        </div>
    </x-filament::section>

</x-filament-panels::page>

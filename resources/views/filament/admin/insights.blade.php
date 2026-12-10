<x-filament-panels::page>

    <x-filament::section
        heading="What the numbers say"
        description="Rule-based analysis of PASADA operational data."
    >
        <ul class="list-disc space-y-2 pl-5">
            @forelse ($findings as $line)
                <li>{{ $line }}</li>
            @empty
                <li>No insights are available yet.</li>
            @endforelse
        </ul>
    </x-filament::section>

    @if ($draft !== '')
        <x-filament::section
            heading="Edit, then publish"
            description="Review your announcement before publishing."
        >
            <form wire:submit="publish" class="space-y-4">

                <x-filament::input.wrapper>
                    <x-filament::input
                        wire:model="draftTitle"
                        aria-label="Announcement title"
                        placeholder="Announcement title"
                    />
                </x-filament::input.wrapper>

                <textarea
                    wire:model="draft"
                    rows="7"
                    aria-label="Announcement message"
                    placeholder="Announcement message"
                    class="w-full rounded-lg border border-gray-300 bg-transparent p-3 dark:border-gray-700"
                ></textarea>

                <x-filament::button type="submit">
                    Publish announcement
                </x-filament::button>

            </form>
        </x-filament::section>
    @endif

</x-filament-panels::page>

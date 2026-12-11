<x-filament-panels::page>
    <div class="insights-workspace">
        <section class="insights-summary-panel">
            <div class="insights-panel-heading"><span>Operations intelligence</span><h2>What the numbers say</h2><p>Rule-based analysis of PASADA operational data.</p></div>
            <ul class="insights-list">
                @forelse ($findings as $line)
                    <li>{{ $line }}</li>
                @empty
                    <li>No insights are available yet.</li>
                @endforelse
            </ul>
        </section>

        @if ($draft !== '')
            <section class="insights-editor-panel">
                <div class="insights-panel-heading"><span>Announcement editor</span><h2>Edit, then publish</h2><p>Review your announcement before publishing.</p></div>
                <form wire:submit="publish" class="insights-editor-form">
                    <label for="draft-title">Announcement title</label>
                    <x-filament::input.wrapper>
                        <x-filament::input id="draft-title" wire:model="draftTitle" aria-label="Announcement title" placeholder="Announcement title" required minlength="3" maxlength="120" autocomplete="off" aria-invalid="{{ $errors->has('draftTitle') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('draftTitle') ? 'draft-title-error' : '' }}" />
                    </x-filament::input.wrapper>
                    @error('draftTitle')<p id="draft-title-error" class="pz-field-error" role="alert">{{ $message }}</p>@enderror
                    <label for="draft-message">Announcement message</label>
                    <textarea id="draft-message" wire:model="draft" rows="7" aria-label="Announcement message" placeholder="Announcement message" required minlength="3" maxlength="2000" aria-invalid="{{ $errors->has('draft') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('draft') ? 'draft-message-error' : '' }}"></textarea>
                    @error('draft')<p id="draft-message-error" class="pz-field-error" role="alert">{{ $message }}</p>@enderror
                    <x-filament::button type="submit">Publish announcement</x-filament::button>
                </form>
            </section>
        @endif
    </div>
</x-filament-panels::page>

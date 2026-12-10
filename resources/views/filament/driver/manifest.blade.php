<x-filament-panels::page>
    <x-filament::section>
        <label for="trip">Trip</label>
        <x-filament::input.wrapper>
            <x-filament::input.select id="trip" wire:model.live="tripId">
                <option value="">Choose a trip</option>
                @foreach($trips as $option)
                    <option value="{{ $option->id }}">{{ $option->reference }} {{ $option->route->name }}</option>
                @endforeach
            </x-filament::input.select>
        </x-filament::input.wrapper>

        @if($trip)
            <label for="station">Station where you are now</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="station" wire:model="stationId">
                    <option value="">Choose a station</option>
                    @foreach($trip->route->stations as $station)
                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
            @error('stationId')<p role="alert">{{ $message }}</p>@enderror

            <form wire:submit="board" style="margin-top:12px">
                <label for="code">QR token or TKT- reference</label>
                <x-filament::input.wrapper>
                    <x-filament::input id="code" wire:model="code" autocomplete="off" />
                </x-filament::input.wrapper>
                @error('code')<p role="alert">{{ $message }}</p>@enderror
                <div style="display:flex;gap:8px;margin-top:8px">
                    <x-filament::button type="submit" size="xl">Board</x-filament::button>
                    <x-filament::button type="button" size="xl" color="gray" x-data="{}"
                        x-on:click="window.pasadaScan(token => { $wire.set('code', token); $wire.board(); })">Scan with camera</x-filament::button>
                </div>
            </form>
            <div id="psd-reader" wire:ignore style="max-width:320px"></div>
        @endif
    </x-filament::section>

    @if($trip)
        <x-filament::section heading="Manifest">
            <div style="overflow-x:auto">
                <table style="width:100%;text-align:left">
                    <thead><tr><th>Rider</th><th>From</th><th>To</th><th>State</th><th></th></tr></thead>
                    <tbody>
                    @forelse($bookings as $booking)
                        @foreach($booking->riders as $rider)
                            <tr wire:key="rider-{{ $rider->id }}">
                                <td>{{ $rider->rider_name }}</td>
                                <td>{{ $booking->origin->name }}</td>
                                <td>{{ $booking->destination->name }}</td>
                                <td>{{ $rider->alighting ? 'Alighted' : ($rider->boarding ? 'On board' : ($booking->status->value === 'pending' ? 'Unpaid' : 'Waiting')) }}</td>
                                <td>
                                    @if($rider->boarding && ! $rider->alighting)
                                        <x-filament::button size="lg" wire:click="alight({{ $rider->id }})">Alight</x-filament::button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="5">No riders booked yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @endif

    <script src="{{ asset('js/pasada-scan.js') }}"></script>
</x-filament-panels::page>

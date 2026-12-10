<x-filament-panels::page>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px">
        @forelse($tickets as ['ticket' => $ticket, 'qr' => $qr])
            @php($booking = $ticket->rider->booking)
            <div wire:key="ticket-{{ $ticket->id }}">
                <div class="psd-hang" x-data="{ back: false }">
                    <button type="button" class="psd-flip" :class="back && 'is-flipped'" x-on:click="back = ! back" :aria-pressed="back" aria-label="Flip ticket">
                        <span class="psd-glass">
                            <strong>PASADA</strong><br>{{ $ticket->rider->rider_name }}<br>
                            <small>{{ $code }} &middot; {{ $ticket->reference }}</small>
                            <p>{{ $booking->trip->route->name }}<br>{{ $booking->origin->name }} to {{ $booking->destination->name }}</p>
                            <p>{{ $booking->trip->departs_at->format('M d, g:i A') }}<br>{{ $booking->trip->reference }}<br>₱{{ $booking->fare_each }}</p>
                            <small>Tap to show QR</small>
                        </span>
                        <span class="psd-glass">
                            <img src="{{ $qr }}" alt="QR for {{ $ticket->reference }}" class="psd-qr">
                            {{ $ticket->reference }}<br>
                            <span class="psd-badge">{{ $ticket->status->getLabel() }}</span>
                        </span>
                    </button>
                </div>
                <p style="text-align:center">
                    <x-export-buttons :pdf="route('print', ['ticket', $ticket->id, 'pdf'])" :docx="route('print', ['ticket', $ticket->id, 'docx'])" :xlsx="route('print', ['ticket', $ticket->id, 'xlsx'])" />
                </p>
            </div>
        @empty
            <p>No tickets yet. Book a trip first.</p>
        @endforelse
    </div>
</x-filament-panels::page>

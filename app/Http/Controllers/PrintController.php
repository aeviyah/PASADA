<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\DriverPayout;
use App\Models\DriverProfile;
use App\Models\PassengerProfile;
use App\Models\Payment;
use App\Models\QrTicket;
use App\Models\Receipt;
use App\Models\Trip;
use App\Models\User;
use App\Services\DocumentExporter;
use App\Services\QrCodeService;

/** Admin and auditor see all; drivers and passengers only what they own. */
class PrintController extends Controller
{
    public function __invoke(string $type, int $id, string $format)
    {
        abort_unless(in_array($format, DocumentExporter::FORMATS, true), 404);
        $user = auth()->user();
        abort_unless($user->is_active, 403);

        $doc = match ($type) {
            'ticket' => $this->ticket($user, $id),
            'receipt' => $this->receipt($user, $id),
            'manifest' => $this->manifest($user, $id),
            'boarding' => $this->movementReport($user, $id, 'boarding'),
            'alighting' => $this->movementReport($user, $id, 'alighting'),
            'earnings' => $this->earnings($user, $id),
            'payout' => $this->payout($user, $id),
            'idcard' => $this->idCard($user, $id),
            'daily' => $this->daily($user),
            default => abort(404),
        };

        return DocumentExporter::download($format, $doc);
    }

    private function ticket(User $user, int $id): array
    {
        $ticket = QrTicket::with('rider.booking.trip.route', 'rider.booking.origin', 'rider.booking.destination', 'rider.booking.passenger')->findOrFail($id);
        $booking = $ticket->rider->booking;
        abort_unless($user->isStaff() || $booking->passenger->user_id === $user->id, 403);
        $qr = app(QrCodeService::class);

        return [
            'title' => 'Ride Ticket '.$ticket->reference,
            'paper' => 'receipt',
            'qr' => $qr->svgDataUri($qr->token($ticket)),
            'meta' => [
                'Rider' => $ticket->rider->rider_name,
                'Booking' => $booking->reference,
                'Route' => $booking->trip->route->name,
                'From' => $booking->origin->name,
                'To' => $booking->destination->name,
                'Departs' => $booking->trip->departs_at->format('M d, Y g:i A'),
                'Fare' => 'PHP '.number_format((float) $booking->fare_each, 2),
                'Status' => $ticket->status->getLabel(),
            ],
            'filename' => $ticket->reference,
        ];
    }

    private function receipt(User $user, int $id): array
    {
        $receipt = Receipt::with('payment.booking.passenger.user', 'payment.booking.trip.route')->findOrFail($id);
        $booking = $receipt->payment->booking;
        abort_unless($user->isStaff() || $booking->passenger->user_id === $user->id, 403);

        return [
            'title' => 'Official Receipt '.$receipt->reference,
            'paper' => 'receipt',
            'meta' => [
                'Received from' => $booking->passenger->user->name,
                'Booking' => $booking->reference,
                'Route' => $booking->trip->route->name,
                'Paid' => $receipt->payment->paid_at->format('M d, Y g:i A'),
                'Method' => ucfirst($receipt->payment->method),
            ],
            'headings' => ['Riders', 'Fare', 'Amount'],
            'rows' => [[$booking->quantity, number_format((float) $booking->fare_each, 2), number_format((float) $receipt->payment->amount, 2)]],
            'totals' => ['Total (PHP)' => number_format((float) $receipt->payment->amount, 2)],
            'filename' => $receipt->reference,
        ];
    }

    private function manifest(User $user, int $id): array
    {
        $trip = Trip::with('route', 'trolley', 'driver.user')->findOrFail($id);
        abort_unless($user->isStaff() || $trip->driver->user_id === $user->id, 403);
        $bookings = $trip->bookings()->where('status', '!=', 'cancelled')
            ->with('riders.boarding', 'riders.alighting', 'origin', 'destination')->get();

        $rows = [];
        foreach ($bookings as $booking) {
            foreach ($booking->riders as $rider) {
                $rows[] = [
                    $booking->reference, $rider->rider_name, $booking->origin->name, $booking->destination->name,
                    $rider->boarding?->boarded_at->format('g:i A') ?? '-',
                    $rider->alighting?->alighted_at->format('g:i A') ?? '-',
                ];
            }
        }

        return [
            'title' => 'Trip Manifest '.$trip->reference,
            'subtitle' => "{$trip->route->name} | {$trip->departs_at->format('M d, Y g:i A')} | {$trip->trolley->code} | {$trip->driver->user->name}",
            'headings' => ['Booking', 'Rider', 'From', 'To', 'Boarded', 'Alighted'],
            'rows' => $rows,
            'totals' => ['Riders' => count($rows)],
            'signatures' => ['Driver', 'Station officer'],
            'filename' => 'manifest-'.$trip->reference,
        ];
    }


    private function movementReport(User $user, int $id, string $type): array
    {
        $trip = Trip::with('route', 'driver.user')->findOrFail($id);
        abort_unless($user->isStaff() || $trip->driver?->user_id === $user->id, 403);
        $bookings = $trip->bookings()->where('status', '!=', 'cancelled')
            ->with(['riders.boarding.station', 'riders.alighting.station', 'origin', 'destination'])->get();
        $rows = [];
        foreach ($bookings as $booking) {
            foreach ($booking->riders as $rider) {
                $record = $type === 'boarding' ? $rider->boarding : $rider->alighting;
                if (! $record) continue;
                $rows[] = [
                    $booking->reference,
                    $rider->rider_name,
                    $record->station?->name ?? '-',
                    ($type === 'boarding' ? $record->boarded_at : $record->alighted_at)?->format('M d, Y g:i A') ?? '-',
                ];
            }
        }

        return [
            'title' => ucfirst($type).' Report '.$trip->reference,
            'subtitle' => $trip->route->name.' | '.$trip->departs_at->format('M d, Y g:i A'),
            'headings' => ['Booking', 'Rider', 'Station', 'Recorded at'],
            'rows' => $rows,
            'totals' => ['Records' => count($rows)],
            'filename' => $type.'-'.$trip->reference,
        ];
    }

    private function earnings(User $user, int $driverId): array
    {
        $driver = DriverProfile::with('user')->findOrFail($driverId);
        abort_unless($user->isStaff() || $driver->user_id === $user->id, 403);
        $earnings = $driver->earnings()->with('trip')->latest()->get();
        $hours = $driver->attendances()->get()->sum(fn ($a) => $a->hours());

        return [
            'title' => 'Earnings Statement '.$driver->code,
            'subtitle' => $driver->user->name,
            'meta' => ['Hours on duty (all time)' => number_format($hours, 2)],
            'headings' => ['Trip', 'Date', 'Riders', 'Amount', 'Status'],
            'rows' => $earnings->map(fn ($e) => [
                $e->trip->reference, $e->created_at->format('M d, Y'), $e->rule_snapshot['riders'] ?? 0,
                number_format((float) $e->amount, 2), $e->status->getLabel(),
            ])->all(),
            'totals' => ['Total (PHP)' => number_format((float) $earnings->sum('amount'), 2)],
            'signatures' => ['Driver', 'Treasurer'],
            'filename' => 'earnings-'.$driver->code,
        ];
    }

    private function payout(User $user, int $id): array
    {
        $payout = DriverPayout::with('driver.user', 'items.earning.trip')->findOrFail($id);
        abort_unless($user->isStaff() || $payout->driver->user_id === $user->id, 403);

        return [
            'title' => 'Payout '.$payout->id,
            'subtitle' => $payout->driver->code.' '.$payout->driver->user->name,
            'headings' => ['Trip', 'Amount'],
            'rows' => $payout->items->map(fn ($i) => [$i->earning->trip->reference, number_format((float) $i->earning->amount, 2)])->all(),
            'totals' => ['Paid (PHP)' => number_format((float) $payout->total, 2)],
            'signatures' => ['Received by', 'Released by'],
        ];
    }

    private function idCard(User $user, int $userId): array
    {
        $owner = User::with('driverProfile', 'passengerProfile')->findOrFail($userId);
        abort_unless($user->isStaff() || $owner->id === $user->id, 403);
        $profile = $owner->driverProfile ?? $owner->passengerProfile ?? abort(404);

        return [
            'title' => ($profile instanceof PassengerProfile ? 'Passenger' : 'Driver').' ID Card',
            'paper' => 'receipt',
            'meta' => ['ID' => $profile->code, 'Name' => $owner->name],
            'qr' => app(QrCodeService::class)->svgDataUri($profile->code),
            'filename' => 'id-'.$profile->code,
        ];
    }

    private function daily(User $user): array
    {
        abort_unless($user->isStaff(), 403);
        $date = request()->date('date') ?? today();
        $payments = Payment::with('booking.trip.route', 'booking.trip.driver.user', 'receipt')
            ->whereDate('paid_at', $date)->orderBy('paid_at')->get();

        return [
            'title' => 'Daily Collection Report',
            'subtitle' => $date->format('F d, Y'),
            'headings' => ['Receipt', 'Time', 'Route', 'Driver', 'Amount'],
            'rows' => $payments->map(fn ($p) => [
                $p->receipt->reference, $p->paid_at->format('g:i A'), $p->booking->trip->route->name,
                $p->booking->trip->driver->user->name, number_format((float) $p->amount, 2),
            ])->all(),
            'totals' => ['Collected (PHP)' => number_format((float) $payments->sum('amount'), 2)],
            'signatures' => ['Prepared by', 'Checked by'],
        ];
    }
}

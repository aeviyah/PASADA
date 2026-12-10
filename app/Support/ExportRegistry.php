<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\DriverAttendance;
use App\Models\DriverEarning;
use App\Models\DriverPayout;
use App\Models\Feedback;
use App\Models\Incident;
use App\Models\LoginHistory;
use App\Models\RailRoute;
use App\Models\Station;
use App\Models\Trip;
use App\Models\Trolley;
use App\Models\TrolleyAppearance;
use App\Models\TrolleyPhoto;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * One place that says what every exportable list looks like (title, columns, rows)
 * and who may export it. Used by ExportController for PDF / Word / Excel.
 *
 * 'scope' receives the query and the signed-in user and returns the query the user
 * is allowed to see, or null when that user may not export this at all.
 */
class ExportRegistry
{
    /** Turns enums, booleans, dates and nulls into plain printable text. */
    public static function text(mixed $value): string
    {
        return match (true) {
            $value === null || $value === '' => '-',
            is_bool($value) => $value ? 'Yes' : 'No',
            $value instanceof \UnitEnum && method_exists($value, 'getLabel') => (string) $value->getLabel(),
            $value instanceof \DateTimeInterface => $value->format('M d, Y g:i A'),
            default => (string) $value,
        };
    }

    private static function staffOnly(): \Closure
    {
        return fn (Builder $q, User $u) => $u->isStaff() ? $q : null;
    }

    private static function money(mixed $v): string
    {
        return number_format((float) $v, 2);
    }

    /** @return array<string,array<string,mixed>> */
    public static function all(): array
    {
        return [
            'driver_attendance' => [
                'title' => 'Driver Attendance',
                'model' => DriverAttendance::class,
                'with' => ['driver.user'],
                'order' => ['time_in', 'desc'],
                'headings' => ['Driver', 'Driver ID', 'Time in', 'Time out', 'Hours'],
                'row' => fn (DriverAttendance $r) => [
                    $r->driver?->user?->name ?? '-', $r->driver?->code ?? '-', self::text($r->time_in),
                    $r->time_out ? self::text($r->time_out) : 'On duty', number_format($r->hours(), 2),
                ],
                'totals' => fn ($rows) => ['Records' => $rows->count(), 'Total hours' => number_format($rows->sum(fn ($a) => $a->hours()), 2)],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->driverProfile ? $q->where('driver_id', $u->driverProfile->id) : null),
            ],
            'incident' => [
                'title' => 'Incident Report',
                'model' => Incident::class,
                'with' => ['driver.user', 'trip'],
                'order' => ['id', 'desc'],
                'headings' => ['#', 'Title', 'Driver', 'Trip', 'Status', 'Details', 'Reported'],
                'row' => fn (Incident $r) => [
                    $r->id, $r->title, $r->driver?->user?->name ?? '-', $r->trip?->reference ?? '-',
                    self::text($r->status), $r->details, self::text($r->created_at),
                ],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->driverProfile ? $q->where('driver_id', $u->driverProfile->id) : null),
            ],
            'route' => [
                'title' => 'Routes',
                'model' => RailRoute::class,
                'with' => ['stations', 'fareRule'],
                'order' => ['name', 'asc'],
                'headings' => ['Route', 'Stations', 'Base fare (PHP)', 'Per station (PHP)', 'Active'],
                'row' => fn (RailRoute $r) => [
                    $r->name, $r->stations->count(), self::money($r->fareRule?->base_fare ?? 0),
                    self::money($r->fareRule?->per_station ?? 0), self::text($r->is_active),
                ],
                'detail' => fn (RailRoute $r) => [
                    'meta' => ['Route' => $r->name, 'Active' => self::text($r->is_active),
                        'Base fare (PHP)' => self::money($r->fareRule?->base_fare ?? 0),
                        'Per station (PHP)' => self::money($r->fareRule?->per_station ?? 0)],
                    'headings' => ['#', 'Station', 'Landmark', 'Minutes from start', 'Checkpoint'],
                    'rows' => $r->stations->map(fn ($s) => [
                        $s->pivot->sequence_number, $s->name, $s->landmark ?? '-', $s->pivot->minutes_from_start,
                        self::text((bool) $s->pivot->is_checkpoint),
                    ])->all(),
                ],
                'scope' => self::staffOnly(),
            ],
            'station' => [
                'title' => 'Stations',
                'model' => Station::class,
                'with' => ['routes'],
                'order' => ['name', 'asc'],
                'headings' => ['Station', 'Landmark', 'Latitude', 'Longitude', 'Routes'],
                'row' => fn (Station $r) => [
                    $r->name, $r->landmark ?? '-', $r->latitude ?? '-', $r->longitude ?? '-',
                    $r->routes->pluck('name')->implode(', ') ?: '-',
                ],
                'scope' => self::staffOnly(),
            ],
            'feedback' => [
                'title' => 'Passenger Feedback',
                'model' => Feedback::class,
                'with' => ['booking.trip.route'],
                'order' => ['id', 'desc'],
                'headings' => ['Booking', 'Route', 'Rating', 'Comment', 'Submitted'],
                'row' => fn (Feedback $r) => [
                    $r->booking?->reference ?? '-', $r->booking?->trip?->route?->name ?? '-',
                    $r->rating.' / 5', $r->comment ?? '-', self::text($r->created_at),
                ],
                'totals' => fn ($rows) => ['Responses' => $rows->count(), 'Average rating' => $rows->count() ? number_format($rows->avg('rating'), 2) : '-'],
                'scope' => self::staffOnly(),
            ],
            'driver_payout' => [
                'title' => 'Driver Payouts',
                'model' => DriverPayout::class,
                'with' => ['driver.user', 'processor'],
                'withCount' => ['items'],
                'order' => ['paid_at', 'desc'],
                'headings' => ['Payout #', 'Driver', 'Driver ID', 'Trips paid', 'Total (PHP)', 'Processed by', 'Paid at'],
                'row' => fn (DriverPayout $r) => [
                    $r->id, $r->driver?->user?->name ?? '-', $r->driver?->code ?? '-', $r->items_count ?? 0,
                    self::money($r->total), $r->processor?->name ?? '-', self::text($r->paid_at),
                ],
                'totals' => fn ($rows) => ['Payouts' => $rows->count(), 'Total paid (PHP)' => self::money($rows->sum('total'))],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->driverProfile ? $q->where('driver_id', $u->driverProfile->id) : null),
            ],
            'driver_earning' => [
                'title' => 'Driver Earnings',
                'model' => DriverEarning::class,
                'with' => ['driver.user', 'trip'],
                'order' => ['id', 'desc'],
                'headings' => ['Driver', 'Trip', 'Date', 'Riders', 'Amount (PHP)', 'Status'],
                'row' => fn (DriverEarning $r) => [
                    $r->driver?->user?->name ?? '-', $r->trip?->reference ?? '-', self::text($r->created_at),
                    $r->rule_snapshot['riders'] ?? 0, self::money($r->amount), self::text($r->status),
                ],
                'totals' => fn ($rows) => ['Earnings' => $rows->count(), 'Total (PHP)' => self::money($rows->sum('amount'))],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->driverProfile ? $q->where('driver_id', $u->driverProfile->id) : null),
            ],
            'trip' => [
                'title' => 'Trips',
                'model' => Trip::class,
                'with' => ['route', 'trolley', 'driver.user'],
                'order' => ['departs_at', 'desc'],
                'headings' => ['Reference', 'Route', 'Skit', 'Driver', 'Departs', 'Arrives', 'Status'],
                'row' => fn (Trip $r) => [
                    $r->reference, $r->route?->name ?? '-', $r->trolley?->code ?? '-', $r->driver?->user?->name ?? '-',
                    self::text($r->departs_at), self::text($r->arrives_at), self::text($r->status),
                ],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->driverProfile ? $q->where('driver_id', $u->driverProfile->id) : null),
            ],
            'booking' => [
                'title' => 'Bookings',
                'model' => Booking::class,
                'with' => ['trip.route', 'origin', 'destination', 'passenger.user'],
                'order' => ['id', 'desc'],
                'headings' => ['Reference', 'Route', 'From', 'To', 'Departs', 'Riders', 'Total (PHP)', 'Status'],
                'row' => fn (Booking $r) => [
                    $r->reference, $r->trip?->route?->name ?? '-', $r->origin?->name ?? '-', $r->destination?->name ?? '-',
                    self::text($r->trip?->departs_at), $r->quantity, self::money($r->total), self::text($r->status),
                ],
                'totals' => fn ($rows) => ['Bookings' => $rows->count(), 'Total (PHP)' => self::money($rows->sum('total'))],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->passengerProfile ? $q->where('passenger_id', $u->passengerProfile->id) : null),
            ],
            'journey' => [
                'title' => 'Journey History',
                'model' => BookingPassenger::class,
                'with' => ['booking.trip.route', 'booking.origin', 'booking.destination', 'boarding', 'alighting'],
                'order' => ['id', 'desc'],
                'always' => fn (Builder $q) => $q->whereHas('boarding'),
                'headings' => ['Booking', 'Rider', 'Route', 'From', 'To', 'Boarded', 'Alighted'],
                'row' => fn (BookingPassenger $r) => [
                    $r->booking?->reference ?? '-', $r->rider_name, $r->booking?->trip?->route?->name ?? '-',
                    $r->booking?->origin?->name ?? '-', $r->booking?->destination?->name ?? '-',
                    self::text($r->boarding?->boarded_at), self::text($r->alighting?->alighted_at),
                ],
                'scope' => fn (Builder $q, User $u) => $u->isStaff() ? $q
                    : ($u->passengerProfile
                        ? $q->whereHas('booking', fn ($b) => $b->where('passenger_id', $u->passengerProfile->id))
                        : null),
            ],
            'trolley' => [
                'title' => 'Skits (Fleet)',
                'model' => Trolley::class,
                'with' => ['driver.user'],
                'order' => ['code', 'asc'],
                'headings' => ['Code', 'Fleet no.', 'Plate', 'Model', 'Capacity', 'Status', 'Driver'],
                'row' => fn (Trolley $r) => [
                    $r->code, $r->fleet_number, $r->plate, $r->model, $r->capacity, self::text($r->status),
                    $r->driver?->user?->name ?? 'Unassigned',
                ],
                'scope' => self::staffOnly(),
            ],
            'trolley_appearance' => [
                'title' => 'Skit Looks',
                'model' => TrolleyAppearance::class,
                'with' => ['trolley', 'submitter'],
                'order' => ['id', 'desc'],
                'headings' => ['Skit', 'Version', 'Status', 'Submitted by', 'Look', 'Reason', 'Submitted'],
                'row' => fn (TrolleyAppearance $r) => [
                    $r->trolley?->code ?? '-', 'v'.$r->version, self::text($r->status), $r->submitter?->name ?? '-',
                    collect($r->config ?? [])->map(fn ($v, $k) => $k.': '.(is_scalar($v) ? $v : json_encode($v)))->implode('; '),
                    $r->reason ?? '-', self::text($r->created_at),
                ],
                'scope' => self::staffOnly(),
            ],
            'trolley_photo' => [
                'title' => 'Skit Photos',
                'model' => TrolleyPhoto::class,
                'with' => ['trolley', 'uploader'],
                'order' => ['id', 'desc'],
                'headings' => ['Skit', 'Uploaded by', 'Type', 'Size (KB)', 'Approved', 'Uploaded'],
                'row' => fn (TrolleyPhoto $r) => [
                    $r->trolley?->code ?? '-', $r->uploader?->name ?? '-', $r->mime_type,
                    number_format($r->size_bytes / 1024, 1), self::text($r->is_approved), self::text($r->created_at),
                ],
                'scope' => self::staffOnly(),
            ],
            'activity_log' => [
                'title' => 'Audit Trail',
                'model' => ActivityLog::class,
                'with' => ['user'],
                'order' => ['id', 'desc'],
                'headings' => ['Date', 'User', 'Action', 'Entity', 'Details', 'IP'],
                'row' => fn (ActivityLog $r) => [
                    self::text($r->created_at), $r->user?->name ?? 'System', $r->action, $r->entity ?? '-', $r->details ?? '-', $r->ip ?? '-',
                ],
                'scope' => self::staffOnly(),
            ],
            'announcement' => [
                'title' => 'Announcements',
                'model' => Announcement::class,
                'order' => ['id', 'desc'],
                'headings' => ['Title', 'Message', 'Published', 'Created'],
                'row' => fn (Announcement $r) => [$r->title, $r->body, self::text($r->is_published), self::text($r->created_at)],
                'scope' => self::staffOnly(),
            ],
            'login_history' => [
                'title' => 'Sign-in Records',
                'model' => LoginHistory::class,
                'with' => ['user'],
                'order' => ['id', 'desc'],
                'headings' => ['Time', 'User', 'Result', 'IP', 'Device'],
                'row' => fn (LoginHistory $r) => [
                    self::text($r->created_at), $r->user?->email ?? '-', $r->success ? 'Success' : 'Failed', $r->ip ?? '-', $r->device ?? '-',
                ],
                'scope' => self::staffOnly(),
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }
}

<?php

namespace App\Services;

use App\Enums\AppearanceStatus;
use App\Models\Trolley;
use App\Models\TrolleyAppearance;
use App\Models\User;
use App\Support\Audit;
use App\Support\Notify;
use App\Support\Rules;
use DomainException;
use Illuminate\Support\Facades\DB;

class AppearanceService
{
    public const OPTIONS = [
        'material' => ['bamboo' => 'Bamboo', 'wood' => 'Wood', 'steel' => 'Steel'],
        'canopy' => ['none' => 'None', 'flat' => 'Flat', 'curved' => 'Curved'],
        'seats' => ['benches' => 'Benches', 'front' => 'Front-facing'],
        'headlight' => ['round' => 'Round', 'square' => 'Square', 'lantern' => 'Lantern'],
        'taillight' => ['round' => 'Round', 'strip' => 'Strip'],
        'wheels' => ['spoked' => 'Spoked', 'solid' => 'Solid'],
        'tone' => ['silver' => 'Steel blue', 'graphite' => 'Graphite', 'white' => 'White', 'gold' => 'Sunrise gold', 'leaf' => 'Coconut leaf', 'coral' => 'Coral'],
        'paint' => ['natural' => 'Natural material', 'leaf' => 'Coconut green', 'ocean' => 'Ocean', 'coral' => 'Coral', 'sun' => 'Sunrise', 'night' => 'Midnight'],
    ];

    public const DEFAULTS = ['nickname' => '', 'material' => 'bamboo', 'canopy' => 'flat', 'seats' => 'benches', 'headlight' => 'round', 'taillight' => 'round', 'wheels' => 'spoked', 'tone' => 'silver', 'paint' => 'natural', 'decal' => ''];

    public function clean(array $config): array
    {
        $clean = self::DEFAULTS;

        foreach (self::OPTIONS as $key => $options) {
            if (isset($options[$config[$key] ?? ''])) {
                $clean[$key] = $config[$key];
            }
        }

        foreach (['nickname', 'decal'] as $key) {
            $value = trim((string) ($config[$key] ?? ''));

            if (! preg_match(Rules::DECAL, $value) || mb_strlen($value) > 20) {
                throw new DomainException('Nickname and decal allow up to 20 letters, numbers and spaces.');
            }

            $clean[$key] = $value;
        }

        return $clean;
    }

    public function save(Trolley $trolley, array $config, User $driver, bool $submit): TrolleyAppearance
    {
        if ($trolley->driver_id !== $driver->driverProfile?->id) {
            throw new DomainException('You can only edit your assigned skit.');
        }

        return DB::transaction(function () use ($trolley, $config, $driver, $submit) {
            Trolley::query()->lockForUpdate()->findOrFail($trolley->id);

            $appearance = $trolley->appearances()->where('status', AppearanceStatus::Draft)->first()
                ?? $trolley->appearances()->make(['version' => (int) $trolley->appearances()->max('version') + 1]);

            $appearance->fill([
                'config' => $this->clean($config),
                'status' => $submit ? AppearanceStatus::Submitted : AppearanceStatus::Draft,
                'submitted_by' => $driver->id,
            ])->save();

            if ($submit) {
                Audit::log('appearance.submitted', $trolley->code);
                Notify::admins('Skit look to review', "{$trolley->code} version {$appearance->version}");
            }

            return $appearance;
        });
    }

    /** Admin edits a skit's look directly: published straight away as a new approved version. */
    public function publish(Trolley $trolley, array $config, User $admin, ?string $note = null): TrolleyAppearance
    {
        if (! $admin->isAdmin()) {
            throw new DomainException('Only an admin can publish a look.');
        }

        return DB::transaction(function () use ($trolley, $config, $admin, $note) {
            Trolley::query()->lockForUpdate()->findOrFail($trolley->id);

            $appearance = $trolley->appearances()->create([
                'version' => (int) $trolley->appearances()->max('version') + 1,
                'config' => $this->clean($config),
                'status' => AppearanceStatus::Approved,
                'submitted_by' => $admin->id,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'reason' => $note ?: 'Edited by admin',
            ]);
            Audit::log('appearance.published', $trolley->code, $appearance->reason);

            return $appearance;
        });
    }

    public function review(TrolleyAppearance $appearance, bool $approve, User $admin, ?string $reason = null): void
    {
        if (! $admin->isAdmin()) {
            throw new DomainException('Only an admin can review.');
        }

        if ($appearance->status !== AppearanceStatus::Submitted) {
            throw new DomainException('This version is not waiting for review.');
        }

        if (! $approve && blank($reason)) {
            throw new DomainException('A rejection needs a reason.');
        }

        $appearance->update([
            'status' => $approve ? AppearanceStatus::Approved : AppearanceStatus::Rejected,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'reason' => $reason,
        ]);

        Audit::log($approve ? 'appearance.approved' : 'appearance.rejected', $appearance->trolley->code, $reason);
        Notify::user($appearance->submitter, $approve ? 'Skit look approved' : 'Skit look rejected', $reason ?: $appearance->trolley->code);
    }

    /** Revert: re-publish an older approved config as a new version. */
    public function revert(TrolleyAppearance $old, User $admin): TrolleyAppearance
    {
        if (! $admin->isAdmin() || $old->status !== AppearanceStatus::Approved) {
            throw new DomainException('Only an admin can revert to an approved version.');
        }

        $new = $old->trolley->appearances()->create([
            'version' => (int) $old->trolley->appearances()->max('version') + 1,
            'config' => $old->config,
            'status' => AppearanceStatus::Approved,
            'submitted_by' => $old->submitted_by,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'reason' => "Reverted to version {$old->version}",
        ]);
        Audit::log('appearance.reverted', $old->trolley->code, $new->reason);

        return $new;
    }
}

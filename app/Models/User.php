<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Support\Reference;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'is_active', 'is_demo', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret'];

    protected $attributes = ['role' => 'passenger', 'is_active' => true, 'is_demo' => false];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'two_factor_confirmed_at' => 'datetime',
        'two_factor_secret' => 'encrypted',
        'password' => 'hashed',
        'role' => UserRole::class,
        'is_active' => 'boolean',
        'is_demo' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (! config('pasada.email_verification')) {
                $user->email_verified_at ??= now();
            }
        });
        static::saved(fn (User $user) => $user->ensureProfile());
    }

    public function ensureProfile(): void
    {
        if ($this->role === UserRole::Driver && ! $this->driverProfile()->exists()) {
            $this->driverProfile()->create(['code' => Reference::next(DriverProfile::class, 'code', 'DRV-', 4)]);
        }

        if ($this->role === UserRole::Passenger && ! $this->passengerProfile()->exists()) {
            $this->passengerProfile()->create(['code' => Reference::next(PassengerProfile::class, 'code', 'PSG-', 4)]);
        }
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active || $this->trashed()) {
            return false;
        }

        if ($this->is_demo && ! config('pasada.demo')) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => in_array($this->role, [UserRole::Admin, UserRole::Auditor], true),
            'driver' => $this->role === UserRole::Driver,
            'passenger' => $this->role === UserRole::Passenger,
            default => false,
        };
    }

    public function hasRole(string $role): bool
    {
        return $this->role instanceof UserRole ? $this->role->value === $role : (string) $this->role === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return collect($roles)->contains(fn ($role) => $this->hasRole((string) $role));
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isStaff(): bool
    {
        return in_array($this->role, [UserRole::Admin, UserRole::Auditor], true);
    }

    public function driverProfile()
    {
        return $this->hasOne(DriverProfile::class);
    }

    public function passengerProfile()
    {
        return $this->hasOne(PassengerProfile::class);
    }

    public function notificationPreferences()
    {
        return $this->hasMany(NotificationPreference::class);
    }
}

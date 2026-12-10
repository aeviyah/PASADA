<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\DriverEarning;
use App\Policies\BookingPolicy;
use App\Policies\DriverEarningPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Booking::class => BookingPolicy::class,
        DriverEarning::class => DriverEarningPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}

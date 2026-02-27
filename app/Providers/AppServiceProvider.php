<?php

namespace App\Providers;

use App\Models\BookedSpot;
use App\Models\Reservation;
use App\Observers\BookedSpotObserver;
use App\Observers\ReservationObserver;
use App\Services\BookedSpotService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Reservation::observe(ReservationObserver::class);
        BookedSpot::observe(BookedSpotObserver::class);
        $this->app->singleton(BookedSpotService::class);
    }
}

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('parking:booked-spot-soft-delete')->dailyAt('00:00')
    ->before(function () {
        Log::channel('daily')->info('parking:booked-spot-soft-delete started at ' . now());
    })
    ->after(function () {
        Log::channel('daily')->info('parking:booked-spot-soft-delete finished at ' . now());
    });

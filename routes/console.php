<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('parking:rotate-parking-statuses')->dailyAt('00:00')
    ->before(function () {
        Log::channel('daily')->info('parking:rotate-parking-statuses started at ' . now());
    })
    ->after(function () {
        Log::channel('daily')->info('parking:rotate-parking-statuses finished at ' . now());
    });

<?php

namespace App\Console\Commands;

use App\Enums\ParkingSpotStatus;
use App\Models\ParkingSpot;
use App\Models\ParkingStatus;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RotateParkingStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parking:rotate-parking-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean past, activate current and create future parking statuses';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today    = Carbon::today();
        $tomorrow = $today->copy()->addDay();
        $dayAfterTomorrow = $today->copy()->addDays(2);

        $deleted = ParkingStatus::where('date', '<', $today)->delete();
        $this->info("Deleted {$deleted} past parking statuses.");

        $activated = ParkingStatus::whereIn('date', [
            $today->toDateString(),
            $tomorrow->toDateString(),
            $dayAfterTomorrow->toDateString(),
        ])->update(['is_active' => true]);
        $this->info("Activated {$activated} parking statuses.");

        $spots = ParkingSpot::all();
        $futureDates  = [
            $today->copy()->addDays(3),
        ];

        $created = 0;
        foreach ($spots as $spot) {
            foreach ($futureDates as $date) {
                $wasCreated = ParkingStatus::updateOrCreate(
                    [
                        'spot_id' => $spot->id,
                        'date'    => $date->toDateString(),
                    ],
                    [
                        'slot_morning'   => ParkingSpotStatus::Available,
                        'slot_afternoon' => ParkingSpotStatus::Available,
                        'slot_evening'   => ParkingSpotStatus::Available,
                        'is_active'      => false,
                    ]
                )->wasRecentlyCreated;

                if ($wasCreated) $created++;
            }
        }

        $this->info("Created {$created} future parking statuses.");
        $this->info('Done!');
    }
}

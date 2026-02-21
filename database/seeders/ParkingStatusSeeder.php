<?php

namespace Database\Seeders;

use App\Enums\ParkingSlotStatus;
use App\Enums\ParkingSpotStatus;
use App\Models\ParkingSpot;
use App\Models\ParkingStatus;
use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParkingStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spots = ParkingSpot::all();
        $today = Carbon::today();

        $dates = [
            $today->copy(),                    // today
            $today->copy()->addDay(1),         // tomorrow
            $today->copy()->addDay(2),         // day after tomorrow
            $today->copy()->addDay(3),         // last day - is_active false
        ];

        foreach ($spots as $spot) {
            foreach ($dates as $index => $date) {
                $isLastDay = $index === array_key_last($dates);

                ParkingStatus::updateOrCreate(
                    [
                        'spot_id'  => $spot->id,
                        'date'         => $date->toDateString(),
                    ],
                    [
                        'slot_morning'   => ParkingSpotStatus::Available,
                        'slot_afternoon' => ParkingSpotStatus::Available,
                        'slot_evening'   => ParkingSpotStatus::Available,
                        'is_active'      => !$isLastDay,
                    ]
                );
            }
        }
    }
}

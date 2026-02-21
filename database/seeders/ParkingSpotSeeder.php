<?php

namespace Database\Seeders;

use App\Models\ParkingSpot;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class ParkingSpotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bottomFloor = (int) env('BOTTOM_FLOOR', 0);
        $topFloor = (int) env('TOP_FLOOR', 0);
        $spots = (int) env('SPOTS_PER_FLOOR', 5);

        for ($floor = $bottomFloor; $floor <= $topFloor; $floor++) {
            for ($spot = 1; $spot <= $spots; $spot++) {
                $type = $spot === $spots ? 'handicap' : 'regular';
                $spotNumber = ($floor >= 0 ? 1 : -1) * (abs($floor) * 100 + $spot);;

                ParkingSpot::create([
                    'spot_number'  => $spotNumber,
                    'floor_number' => $floor,
                    'type'         => $type,
                ]);
            }
        }
    }
}

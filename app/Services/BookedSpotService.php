<?php

namespace App\Services;

use App\Events\BookedSpotLoaded;
use App\Models\BookedSpot;
use App\Models\BookedSpotHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookedSpotService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function movePastToSoftDelete(): void
    {
        $today = Carbon::today();
        $deleted = BookedSpot::where('date', '<', $today)->delete();
        Log::info("Deleted {$deleted} pasted booked spot.");
    }

    public function dailyLoad(): void
    {
        Log::info("dailyLoad start");
        $booked_spots = BookedSpot::all()->makeHidden(['created_at', 'updated_at', 'deleted_at']);
        broadcast(new BookedSpotLoaded('daily.load', $booked_spots));
        Log::info("dailyLoad end");
    }

    public function moveDeletedToHistory(): void
    {
        try {
            DB::transaction(function () {
                // Get all soft deleted rows
                $deletedSpots = BookedSpot::onlyTrashed()->get();

                if ($deletedSpots->isEmpty()) {
                    Log::info('No deleted booked spots to move.');
                    return;
                }

                foreach ($deletedSpots as $spot) {
                    // Insert into history
                    BookedSpotHistory::create([
                        'id'             => $spot->id,
                        'spot_id'        => $spot->spot_id,
                        'reservation_id' => $spot->reservation_id,
                        'date'           => $spot->date,
                        'time_slot'      => $spot->time_slot,
                    ]);

                    // Permanently delete from booked_spots
                    $spot->forceDelete();
                }

                Log::info('Moved deleted booked spots to history', [
                    'count' => $deletedSpots->count(),
                    'time'  => now(),
                ]);
            });
        } catch (\Exception $e) {
            Log::error('Failed to move booked spots to history', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        }
    }
}

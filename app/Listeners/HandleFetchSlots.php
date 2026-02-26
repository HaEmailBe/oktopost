<?php

namespace App\Listeners;

use App\Events\BookedSpotLoaded;
use App\Models\BookedSpot;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class HandleFetchSlots
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $booked_spots = BookedSpot::get(['spot_id', 'date', 'time_slot']);

        broadcast(new BookedSpotLoaded($booked_spots));
    }
}

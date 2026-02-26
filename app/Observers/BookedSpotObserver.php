<?php

namespace App\Observers;

use App\Events\BookedSpotUpdated;
use App\Models\BookedSpot;

class BookedSpotObserver
{
    public $afterCommit = true;
    public function created(BookedSpot $bookedSpot): void
    {
        BookedSpotUpdated::dispatch('created', $bookedSpot);
    }

    public function deleted(BookedSpot $bookedSpot): void
    {
        BookedSpotUpdated::dispatch('deleted', $bookedSpot);
    }
}

<?php

namespace App\Console\Commands;

use App\Jobs\MoveDeletedSpotsToHistory;
use App\Services\BookedSpotService;
use Illuminate\Console\Command;

class BookedSpotSoftDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parking:booked-spot-soft-delete';
    protected $description = 'Soft delete expired booked spots';

    /**
     * Execute the console command.
     */
    public function handle(BookedSpotService $service)
    {
        $service->movePastToSoftDelete();
        $service->dailyLoad();

        MoveDeletedSpotsToHistory::dispatch()->onQueue('history');
    }
}

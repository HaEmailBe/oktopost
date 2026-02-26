<?php

namespace App\Console\Commands;

use App\Models\BookedSpot;
use Carbon\Carbon;
use Illuminate\Console\Command;

class BookedSpotSoftDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parking:booked-spot-soft-delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean past';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        $deleted = BookedSpot::where('date', '<', $today)->delete();
        $this->info("Deleted {$deleted} pasted booked spot .");
    }
}

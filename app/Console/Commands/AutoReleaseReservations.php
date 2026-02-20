<?php

namespace App\Console\Commands;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Console\Command;

class AutoReleaseReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:auto-release';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark expired reservations as completed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now()->toDateTimeString();

        $reservations = Reservation::where('status', ReservationStatus::Booked->value)
            ->where('end_time', '<=', now()->format('H:i'))
            ->get();

        if ($reservations->isEmpty()) {
            $this->info("[$now] No reservations to complete.");
            return;
        }

        Reservation::whereIn('id', $reservations->pluck('id'))
            ->update(['status' => ReservationStatus::Completed->value]);

        $count = $reservations->count();
        $details = $reservations->map(fn($reservation) => "Auto-released Spot #{$reservation->spot->spot_number} (Reservation ID {$reservation->id})")->join(', ');

        $this->info("[$now] $count reservations marked as completed: $details");
    }
}

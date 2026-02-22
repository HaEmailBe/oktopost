<?php

namespace App\Console\Commands;

use App\Enums\ReservationStatus;
use App\Events\ReservationUpdated;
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

        $reservations = Reservation::where('status', ReservationStatus::Booked)
            ->where('end_time', '<=', now())
            ->get();

        if ($reservations->isEmpty()) {
            $this->info("[$now] No reservations to complete.");
            return;
        }

        $reservations->each(function (Reservation $reservation) {
            $reservation->update(['status' => ReservationStatus::Completed]);
        });

        $count = $reservations->count();
        $details = $reservations->map(fn($reservation) => "Auto-released Spot #{$reservation->spot->spot_number} (Reservation ID {$reservation->id})")->join(', ');

        foreach ($reservations as $reservation) {
            broadcast(new ReservationUpdated($reservation))->toOthers();
        }


        $this->info("[$now] $count reservations marked as completed: $details");
    }
}

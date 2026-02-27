<?php

namespace App\Observers;

use App\Enums\ReservationStatus;
use App\Enums\TimeSlot;
use App\Models\BookedSpot;
use App\Models\Reservation;
use Carbon\Carbon;

class ReservationObserver
{
    public $afterCommit = true;
    public function created(Reservation $reservation): void
    {
        $this->syncStatus($reservation);
    }

    public function updated(Reservation $reservation): void
    {
        $this->syncStatus($reservation);
    }

    private function syncStatus(Reservation $reservation): void
    {
        $time_slot = $this->getAffectedSlots($reservation->start_time, $reservation->end_time);

        if ($reservation->status->value == ReservationStatus::Completed->value) {
            BookedSpot::where('reservation_id', $reservation->id)
                ->get()
                ->each(fn($spot) => $spot->delete());
        } elseif ($reservation->status->value == ReservationStatus::Booked->value) {
            BookedSpot::create(
                [
                    'spot_id' => $reservation->spot_id,
                    'reservation_id' => $reservation->id,
                    'date' => $reservation->date,
                    'time_slot' => $time_slot
                ]
            );
        }
    }

    private function getAffectedSlots(string $startTime, string $endTime): string
    {
        $start = Carbon::parse($startTime);
        $end   = Carbon::parse($endTime);

        $morning_start   = Carbon::parse($start->toDateString() . ' 08:00:00');
        $morning_end     = Carbon::parse($start->toDateString() . ' 11:59:59');
        $afternoon_start = Carbon::parse($start->toDateString() . ' 12:00:00');
        $afternoon_end   = Carbon::parse($start->toDateString() . ' 15:59:59');
        $evening_start   = Carbon::parse($start->toDateString() . ' 16:00:00');
        $evening_end     = Carbon::parse($start->toDateString() . ' 20:00:00');

        $slot = '';

        if ($start->lt($morning_end) && $end->gt($morning_start)) {
            $slot = TimeSlot::Morning->value;
        }

        if ($start->lt($afternoon_end) && $end->gt($afternoon_start)) {
            $slot = TimeSlot::Afternoon->value;
        }

        if ($start->lt($evening_end) && $end->gt($evening_start)) {
            $slot = TimeSlot::Evening->value;
        }

        return $slot;
    }
}

<?php

namespace App\Observers;

use App\Enums\ParkingSpotStatus;
use App\Enums\ReservationStatus;
use App\Events\ParkingStatusUpdated;
use App\Models\ParkingStatus;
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
        $date = Carbon::parse($reservation->start_time)->toDateString();

        $status = ParkingStatus::where('spot_id', $reservation->spot_id)
            ->where('date', $date)
            ->first();

        if (!$status) return;

        $slots = $this->getAffectedSlots($reservation->start_time, $reservation->end_time);
        $isBooked = $reservation->status === ReservationStatus::Booked;
        $changed  = false;

        foreach ($slots as $slot) {
            if ($isBooked) {
                if ($status->$slot !== ParkingSpotStatus::Booked) {
                    $status->$slot = ParkingSpotStatus::Booked;
                    $changed = true;
                }
            } else {
                // before freeing the slot check if another reservation still occupies it
                $slotTimes = $this->getSlotTimes($slot, $date);
                $hasOtherBooking = Reservation::where('spot_id', $reservation->spot_id)
                    ->where('id', '!=', $reservation->id)
                    ->where('status', ReservationStatus::Booked)
                    ->where('start_time', '<', $slotTimes['end'])
                    ->where('end_time',   '>', $slotTimes['start'])
                    ->exists();

                $newStatus = $hasOtherBooking
                    ? ParkingSpotStatus::Booked
                    : ParkingSpotStatus::Available;

                if ($status->$slot !== $newStatus) {
                    $status->$slot = $newStatus;
                    $changed = true;
                }
            }
        }

        if (!$changed) return;

        $status->save();

        // broadcast immediately
        broadcast(new ParkingStatusUpdated($status))->toOthers();
    }

    private function getAffectedSlots(string $startTime, string $endTime): array
    {
        $start = Carbon::parse($startTime);
        $end   = Carbon::parse($endTime);
        $slots = [];

        $morning_start   = Carbon::parse($start->toDateString() . ' 08:00:00');
        $morning_end     = Carbon::parse($start->toDateString() . ' 12:00:00');
        $afternoon_start = Carbon::parse($start->toDateString() . ' 12:00:00');
        $afternoon_end   = Carbon::parse($start->toDateString() . ' 16:00:00');
        $evening_start   = Carbon::parse($start->toDateString() . ' 16:00:00');
        $evening_end     = Carbon::parse($start->toDateString() . ' 20:00:00');

        if ($start->lt($morning_end) && $end->gt($morning_start)) {
            $slots[] = 'slot_morning';
        }

        if ($start->lt($afternoon_end) && $end->gt($afternoon_start)) {
            $slots[] = 'slot_afternoon';
        }

        if ($start->lt($evening_end) && $end->gt($evening_start)) {
            $slots[] = 'slot_evening';
        }

        return $slots;
    } //

    private function getSlotTimes(string $slot, string $date): array
    {
        return match ($slot) {
            'slot_morning'   => [
                'start' => Carbon::parse("{$date} 08:00:00"),
                'end'   => Carbon::parse("{$date} 12:00:00"),
            ],
            'slot_afternoon' => [
                'start' => Carbon::parse("{$date} 12:00:00"),
                'end'   => Carbon::parse("{$date} 16:00:00"),
            ],
            'slot_evening'   => [
                'start' => Carbon::parse("{$date} 16:00:00"),
                'end'   => Carbon::parse("{$date} 20:00:00"),
            ],
        };
    }
}

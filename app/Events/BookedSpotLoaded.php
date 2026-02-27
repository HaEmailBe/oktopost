<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class BookedSpotLoaded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Collection $booked_spots;
    public string $eventName;

    /**
     * Create a new event instance.
     */
    public function __construct(string $eventName, Collection $booked_spots)
    {
        $this->eventName = $eventName;
        $this->booked_spots = $booked_spots;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): Channel
    {
        return new Channel('booked.spots');
    }

    public function broadcastAs(): string
    {
        return $this->eventName;
    }

    public function broadcastWith(): array
    {
        return [
            'booked_spots' => $this->booked_spots->map(function ($spot) {
                return [
                    ...$spot->toArray(), // spread all other fields
                    'date' => $spot->date->format('Y-m-d'), // override date field
                ];
            })->toArray(),
        ];
    }
}

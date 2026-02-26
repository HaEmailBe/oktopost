<?php

namespace App\Events;

use App\Models\BookedSpot;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookedSpotUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public string  $action,
        public BookedSpot $bookedSpot,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('booked.spots'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'updated';
    }

    public function broadcastWith(): array
    {
        $payload = [];

        switch ($this->action) {
            case 'created':
                $payload = [
                    'action' => $this->action,
                    'bookedspot' => [
                        'id' => $this->bookedSpot->id,
                        'spot_id' => $this->bookedSpot->spot_id,
                        'date'   => $this->bookedSpot->date,
                        'time_slot'    => $this->bookedSpot->time_slot,
                    ]
                ];
                break;

            case 'deleted':
                $payload = [
                    'action' => $this->action,
                    'bookedspot' => [
                        'id' => $this->bookedSpot->id,
                    ]
                ];
                break;

            default:
                # code...
                break;
        }

        return $payload;
    }
}

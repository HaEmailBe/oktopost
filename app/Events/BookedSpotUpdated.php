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
        return 'update';
    }

    public function broadcastWith(): array
    {
        $payload = [];

        switch ($this->action) {
            case 'add':
                $payload = [
                    'action' => $this->action,
                    'bookedspot' => [
                        'id' => $this->bookedSpot->id,
                        'spot_id' => $this->bookedSpot->spot_id,
                        'date'   => $this->bookedSpot->date->format('Y-m-d'),
                        'time_slot'    => $this->bookedSpot->time_slot,
                    ]
                ];
                break;

            case 'remove':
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

<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\ParkingStatus;

class ParkingStatusUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public ParkingStatus $status
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('parking.floor.' . $this->status->spot->floor_number),
        ];
    }

    public function broadcastAs(): string
    {
        return 'status.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'spot_id'        => $this->status->spot_id,
            'floor_number'   => $this->status->spot->floor_number,
            'spot_number'    => $this->status->spot->spot_number,
            'date'           => $this->status->date,
            'slot_morning'   => $this->status->slot_morning,
            'slot_afternoon' => $this->status->slot_afternoon,
            'slot_evening'   => $this->status->slot_evening,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParkingSpotResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'spot_number'  => $this->spot_number,
            'floor_number' => $this->floor_number,
            // 'floor_label'  => $this->floor_number === 0 ? 'Ground Floor' : 'Floor ' . $this->floor_number,
            'type'         => $this->type,
            // 'created_at'   => $this->created_at->toDateTimeString(),
            // 'updated_at'   => $this->updated_at->toDateTimeString(),
        ];
    }
}

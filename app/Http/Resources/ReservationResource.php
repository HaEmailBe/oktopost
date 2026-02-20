<?php

namespace App\Http\Resources;

use App\Http\Resources\SpotResource;
use App\Http\Resources\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            "attributes" => [
                'spot_id'    => $this->spot_id,
                'start_time' => Carbon::parse($this->start_time)->format('H:i'),
                'end_time'   => Carbon::parse($this->end_time)->format('H:i'),
                'created_at' => $this->created_at->toDateTimeString(),
                'updated_at' => $this->updated_at->toDateTimeString(),
            ],
            "relationships" => [
                "user" => new UserResource($this->user) ?? null,
                "spot" => new SpotResource($this->spot) ?? null,
            ],
        ];
    }
}

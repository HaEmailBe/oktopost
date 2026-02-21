<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\ParkingSpotStatus;

class ParkingStatus extends Model
{
    protected $fillable = [
        'slot_number',
        'floor_number',
        'date',
        'slot_morning',
        'slot_afternoon',
        'slot_evening',
        'is_active',
    ];

    protected $casts = [
        'date' => 'date',
        'is_active'     => 'boolean',
        'slot_morning'  => ParkingSpotStatus::class,
        'slot_afternoon' => ParkingSpotStatus::class,
        'slot_evening'  => ParkingSpotStatus::class,
    ];

    public function spot()
    {
        return $this->belongsTo(ParkingSpot::class, 'spot_id');
    }
}

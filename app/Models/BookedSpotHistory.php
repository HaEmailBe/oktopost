<?php

namespace App\Models;

use App\Models\ParkingSpot;
use Illuminate\Database\Eloquent\Model;
use App\Enums\TimeSlot;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookedSpotHistory extends Model
{
    use SoftDeletes;
    protected $table = 'booked_spots_history';
    protected $guarded = [];

    public $incrementing = false;

    protected $casts = [
        'date' => 'date:Y-m-d',
        'time_slot'  => TimeSlot::class,
    ];

    public function spot()
    {
        return $this->belongsTo(ParkingSpot::class, 'spot_id');
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }
}

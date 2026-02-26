<?php

namespace App\Models;

use App\Models\ParkingSpot;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\TimeSlot;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookedSpot extends Model
{
    /** @use HasFactory<\Database\Factories\BookedSpotFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'spot_id',
        'reservation_id',
        'date',
        'time_slot',
    ];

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

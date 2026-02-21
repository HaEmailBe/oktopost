<?php

namespace App\Models;

use App\Models\ParkingStatus;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSpot extends Model
{
    /** @use HasFactory<\Database\Factories\ParkingSpotFactory> */
    use HasFactory;

    protected $fillable = ['spot_number', 'floor_number', 'type'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
    public function statuses()
    {
        return $this->hasMany(ParkingStatus::class, 'spot_id');
    }
}

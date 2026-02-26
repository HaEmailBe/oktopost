<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use App\Models\ParkingSpot;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;

    protected $fillable = ['date', 'start_time', 'end_time', 'status', 'user_id', 'spot_id'];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'status'     => ReservationStatus::class,
        ];
    }

    public function spot()
    {
        return $this->belongsTo(ParkingSpot::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

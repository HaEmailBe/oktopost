<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookedSpotHistory extends Model
{
    protected $table = 'booked_spots_history';
    protected $guarded = [];

    public $incrementing = false;
}

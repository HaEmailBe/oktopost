<?php

namespace App\Enums;

enum ParkingSpotStatus: string
{
    case Available   = 'available';
    case Booked = 'booked';
}

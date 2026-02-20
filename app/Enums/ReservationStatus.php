<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Booked    = 'booked';
    case Completed = 'completed';
}

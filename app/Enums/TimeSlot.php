<?php

namespace App\Enums;

enum TimeSlot: string
{
    case Morning    = 'morning';
    case Afternoon = 'afternoon';
    case Evening = 'evening';
}

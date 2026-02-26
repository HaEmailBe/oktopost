<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ParkingSpot;
use App\Http\Resources\ParkingSpotResource;

class ParkingSpotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spots = ParkingSpot::orderBy('spot_number')->get();

        return ParkingSpotResource::collection($spots);
    }
}

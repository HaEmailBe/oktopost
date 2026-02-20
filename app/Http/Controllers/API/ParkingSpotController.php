<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParkingSpotRequest;
use App\Http\Requests\UpdateParkingSpotRequest;
use App\Models\ParkingSpot;
use App\Http\Resources\ParkingSpotResource;

class ParkingSpotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spots = ParkingSpot::orderBy('spot_number', 'DESC')->get();

        return ParkingSpotResource::collection($spots);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreParkingSpotRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ParkingSpot $parkingSpot)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateParkingSpotRequest $request, ParkingSpot $parkingSpot)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ParkingSpot $parkingSpot)
    {
        //
    }
}

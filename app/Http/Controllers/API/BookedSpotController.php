<?php

namespace App\Http\Controllers\API;

use App\Events\BookedSpotLoaded;
use App\Http\Controllers\Controller;
use App\Models\BookedSpot;
use Illuminate\Http\Response;

class BookedSpotController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function load(BookedSpot $bookedSpot)
    {
        $booked_spots =  BookedSpot::all()->makeHidden(['created_at', 'updated_at', 'deleted_at']);
        broadcast(new BookedSpotLoaded('load', $booked_spots));
        return response()->json(['message' => 'ok'], Response::HTTP_OK);
    }
}

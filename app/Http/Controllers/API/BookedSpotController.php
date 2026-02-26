<?php

namespace App\Http\Controllers\API;

use App\Events\BookedSpotLoaded;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookedSpotRequest;
use App\Http\Requests\UpdateBookedSpotRequest;
use App\Models\BookedSpot;
use Carbon\Carbon;
use Illuminate\Http\Response;

class BookedSpotController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function load(BookedSpot $bookedSpot)
    {
        $booked_spots =  BookedSpot::all()->makeHidden(['created_at', 'updated_at', 'deleted_at']);
        broadcast(new BookedSpotLoaded($booked_spots));
        return response()->json(['message' => 'ok'], Response::HTTP_OK);
    }
}

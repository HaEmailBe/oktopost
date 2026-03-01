<?php

namespace App\Http\Controllers\API;

use App\Events\BookedSpotLoaded;
use App\Http\Controllers\Controller;
use App\Models\BookedSpot;
use App\Models\BookedSpotHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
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

    public function analytics(Request $request)
    {
        $today = Carbon::today();
        $from_date = $request->has('from_date') ? Carbon::parse($request->from_date) : null;
        $to_date = $request->has('to_date') ? Carbon::parse($request->to_date)->endOfDay() : null;

        $current = null;
        $history = null;

        // run current if to_date is today or in the future
        if (!$to_date || $to_date->greaterThanOrEqualTo($today)) {
            $current = BookedSpot::withTrashed()
                ->join('parking_spots', 'booked_spots.spot_id', '=', 'parking_spots.id')
                ->selectRaw('
            booked_spots.date,
            parking_spots.floor_number,
            parking_spots.spot_number,
            booked_spots.spot_id,
            SUM(CASE WHEN booked_spots.time_slot = "morning" THEN 1 ELSE 0 END) as morning,
            SUM(CASE WHEN booked_spots.time_slot = "afternoon" THEN 1 ELSE 0 END) as afternoon,
            SUM(CASE WHEN booked_spots.time_slot = "evening" THEN 1 ELSE 0 END) as evening
            ')
                ->groupBy('booked_spots.date', 'parking_spots.floor_number',  'parking_spots.spot_number', 'booked_spots.spot_id');

            if ($from_date) $current->where('booked_spots.date', '>=', $from_date);
            if ($to_date)   $current->where('booked_spots.date', '<=', $to_date);
        }

        // run history if from_date is before today
        if (!$from_date || $from_date->lessThan($today)) {
            $history = BookedSpotHistory::withTrashed()
                ->join('parking_spots', 'booked_spots_history.spot_id', '=', 'parking_spots.id')
                ->selectRaw('
                    booked_spots_history.date,
                    parking_spots.floor_number,
                    parking_spots.spot_number,
                    booked_spots_history.spot_id,
                    SUM(CASE WHEN time_slot = "morning" THEN 1 ELSE 0 END) as morning,
                    SUM(CASE WHEN time_slot = "afternoon" THEN 1 ELSE 0 END) as afternoon,
                    SUM(CASE WHEN time_slot = "evening" THEN 1 ELSE 0 END) as evening
                    ')
                ->groupBy('booked_spots_history.date', 'parking_spots.floor_number', 'parking_spots.spot_number', 'booked_spots_history.spot_id');

            if ($from_date) $history->where('booked_spots_history.date', '>=', $from_date);
            if ($to_date)   $history->where('booked_spots_history.date', '<=', $to_date);
        }

        // union if both, otherwise just one
        if ($current && $history) {
            $booked_spots = $current->union($history)->orderBy('date', 'asc')->get();
        } elseif ($current) {
            $booked_spots = $current->orderBy('date', 'asc')->get();
        } elseif ($history) {
            $booked_spots = $history->orderBy('date', 'asc')->get();
        } else {
            $booked_spots = collect();
        }

        $type = $request->input('type', '');
        switch ($type) {
            case 'heatMap':
                $data = $this->toHeatMap($booked_spots);
                break;
            default:
                $data = $booked_spots;
                break;
        }

        return response()->json(array_values($data), Response::HTTP_OK);
    }

    public function toHeatMap($booked_spots)
    {
        $data = [];
        foreach ($booked_spots as $booked_spot) {
            $date  = $booked_spot->date->format('Y-m-d');
            $floor = (string) $booked_spot->floor_number;

            if (!isset($data[$date . '_' . $floor])) {
                $data[$date . '_' . $floor] = [
                    'date'      => $date,
                    'floor'     => $floor,
                    'morning'   => 0,
                    'afternoon' => 0,
                    'evening'   => 0,
                    'value'     => 0,
                ];
            }

            $data[$date . '_' . $floor]['morning']   += (int) ($booked_spot->morning ?? 0);
            $data[$date . '_' . $floor]['afternoon'] += (int) ($booked_spot->afternoon ?? 0);
            $data[$date . '_' . $floor]['evening']   += (int) ($booked_spot->evening ?? 0);
            $data[$date . '_' . $floor]['value']     += (int) ($booked_spot->morning ?? 0) + (int) ($booked_spot->afternoon ?? 0) + (int) ($booked_spot->evening ?? 0);
        }

        return $data;
    }
}

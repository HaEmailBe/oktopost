<?php

namespace App\Http\Controllers\API;

use App\Enums\ReservationStatus;
use App\Events\ReservationCreated;
use App\Events\ReservationUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\ParkingSpot;
use App\Models\Reservation;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReservationRequest $request)
    {
        try {
            $reservation = DB::transaction(function () use ($request) {

                // Lock the spot row until transaction is complete
                $spot = ParkingSpot::lockForUpdate()->findOrFail($request->spot_id);

                // Check if spot is already reserved in the requested time range
                $conflict = Reservation::where('spot_id', $request->spot_id)
                    ->where('status', ReservationStatus::Booked->value)
                    ->where(function ($query) use ($request) {
                        $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                            ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                            ->orWhere(function ($query) use ($request) {
                                $query->where('start_time', '<=', $request->start_time)
                                    ->where('end_time', '>=', $request->end_time);
                            });
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($conflict) {
                    throw new \Exception(
                        "Parking spot #{$spot->spot_number} is already reserved from {$request->start_time} to {$request->end_time}."
                    );
                }

                return Reservation::create([
                    'start_time' => $request->start_time,
                    'end_time'   => $request->end_time,
                    'status'   => ReservationStatus::Booked->value,
                    'user_id'    => auth()->id(),
                    'spot_id'    => $request->spot_id,
                ]);
            });

            broadcast(new ReservationCreated($reservation))->toOthers();
            return response()->json(new ReservationResource($reservation), Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function complete($id)
    {
        $now = now()->toDateTimeString();

        /** @var Reservation $reservation */
        $reservation = Reservation::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', ReservationStatus::Booked)
            ->first();

        if (!$reservation) {
            return response()->json([
                'message' => "[{$now}] Reservation not found or already completed."
            ], Response::HTTP_NOT_FOUND);
        }

        $reservation->update(['status' => ReservationStatus::Completed]);

        broadcast(new ReservationUpdated($reservation))->toOthers();

        return response()->json(['message' => 'Reservation marked as complete.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        //
    }
}

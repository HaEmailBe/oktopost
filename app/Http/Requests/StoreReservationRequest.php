<?php

namespace App\Http\Requests;

use Carbon\Carbon;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxAllowed = Carbon::now(config('app.timezone'))->addDays(2)->endOfDay()->toDateTimeString();

        return [
            'spot_id'    => 'required|exists:parking_spots,id',
            'start_time' => ['required', 'date', 'after_or_equal:now', "before_or_equal:{$maxAllowed}"],
            'end_time'   => ['required', 'date', 'after:start_time',   "before_or_equal:{$maxAllowed}"],
        ];
    }

    public function messages(): array
    {
        return [
            'spot_id.required'           => 'A parking spot is required.',
            'spot_id.exists'             => 'The selected parking spot does not exist.',
            'start_time.required'        => 'Start time is required.',
            'start_time.date'            => 'Start time must be a valid date/timestamp.',
            'start_time.after_or_equal'  => 'Start time cannot be in the past.',
            'start_time.before_or_equal' => 'Start time cannot be later than the end of the day after tomorrow.',
            'end_time.required'          => 'End time is required.',
            'end_time.date'              => 'End time must be a valid date/timestamp.',
            'end_time.after'             => 'End time must be after start time.',
            'end_time.before_or_equal'   => 'End time cannot be later than the end of the day after tomorrow.',
        ];
    }
}

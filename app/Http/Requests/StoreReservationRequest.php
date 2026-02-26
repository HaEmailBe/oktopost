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

    public function stopOnFirstFailure(): bool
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

        $allowedStartTimes = ['08:00', '12:00', '16:00'];

        $timeSlots = [
            '08:00' => '11:59',
            '12:00' => '15:59',
            '16:00' => '20:00',
        ];

        return [
            'spot_id' => 'required|exists:parking_spots,id',
            'date' => [
                'required',
                'date',
                "after_or_equal:today",
                "before_or_equal:{$maxAllowed}"
            ],
            'start_time' => [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) use ($allowedStartTimes) {
                    $time = Carbon::parse($value)->format('H:i');

                    if (!in_array($time, $allowedStartTimes)) {
                        $fail("The {$attribute} must be at 08:00, 12:00, or 16:00.");
                    }
                },
            ],
            'end_time' => [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) use ($timeSlots) {
                    $startTime = Carbon::parse($this->input('start_time'))->format('H:i');
                    $endTime   = Carbon::parse($value)->format('H:i');

                    if (!isset($timeSlots[$startTime])) {
                        $fail("The start time must be at 08:00, 12:00, or 16:00.");
                        return;
                    }

                    $expectedEndTime = $timeSlots[$startTime];

                    if ($endTime !== $expectedEndTime) {
                        $fail("The {$attribute} must be {$expectedEndTime} when start time is {$startTime}.");
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'spot_id.required'           => 'A parking spot is required.',
            'spot_id.exists'             => 'The selected parking spot does not exist.',
            'date.required'              => 'A date is required.',
            'date.date'                  => 'The date must be a valid date.',
            'date.after_or_equal'        => 'The date cannot be in the past.',
            'date.before_or_equal'       => 'The date cannot be later than the day after tomorrow.',
            'start_time.required'        => 'Start time is required.',
            'end_time.required'          => 'End time is required.',
        ];
    }
}

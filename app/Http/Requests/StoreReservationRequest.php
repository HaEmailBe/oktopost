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

    protected function prepareForValidation(): void
    {
        $this->merge([
            'start_time' => $this->start_time
                ? Carbon::parse($this->start_time)->format('H:i')
                : null,
            'end_time'   => $this->end_time
                ? Carbon::parse($this->end_time)->format('H:i')
                : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $endTimeRules = [
            '08:00' => 'in:12:00',
            '12:00' => 'in:16:00',
            '16:00' => 'in:20:00',
        ];

        $endTimeRule = 'required|date_format:H:i';

        if ($this->start_time && isset($endTimeRules[$this->start_time])) {
            $endTimeRule .= '|' . $endTimeRules[$this->start_time];
        }

        return [
            'spot_id' => 'required|exists:parking_spots,id',
            'start_time' => 'required|date_format:H:i|in:08:00,12:00,16:00',
            'end_time'   => $endTimeRule,
        ];
    }

    public function messages(): array
    {
        $allowedEndTime = match ($this->start_time) {
            '08:00' => '12:00',
            '12:00' => '16:00',
            '16:00' => '20:00',
            default => 'a valid time',
        };

        return [
            'start_time.required'    => 'Start time is required.',
            'start_time.date_format' => 'Start time must be in HH:MM format.',
            'start_time.in'          => 'Start time must be 08:00, 12:00, or 16:00.',
            'end_time.required'      => 'End time is required.',
            'end_time.date_format'   => 'End time must be in HH:MM format.',
            'end_time.in'            => "End time must be {$allowedEndTime} when start time is {$this->start_time}.",
        ];
    }
}

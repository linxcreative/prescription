<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'exists:doctors,id'],
            'day_of_week' => ['required', 'integer', 'in:0,1,2,3,4,5,6'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string', 'after:start_time'],
            'max_patient' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

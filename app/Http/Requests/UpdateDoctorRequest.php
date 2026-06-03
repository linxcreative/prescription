<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $doctorId = $this->route('doctor') ?? $this->route('id');

        return [
            'doctor_code' => ['required', Rule::unique('doctors', 'doctor_code')->ignore($doctorId)],
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string'],
            'specialization' => ['nullable', 'string'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

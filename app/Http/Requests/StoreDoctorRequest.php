<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_code' => ['required', 'unique:doctors,doctor_code'],
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string'],
            'specialization' => ['nullable', 'string'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

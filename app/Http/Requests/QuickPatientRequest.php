<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuickPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobile' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:1', 'max:150'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuickRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobile' => ['required', 'string', 'max:20', 'unique:patients,mobile'],
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.unique' => 'A patient with this mobile number already exists. Patient code will be auto-generated.',
        ];
    }
}

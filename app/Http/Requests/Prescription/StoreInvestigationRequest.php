<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvestigationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'investigation_code' => ['required', 'string', 'max:50', 'unique:investigations,investigation_code'],
            'investigation_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

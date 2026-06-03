<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'template_name' => ['required', 'string', 'max:255'],
            'template_category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_favorite' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],

            'diagnoses' => ['nullable', 'array'],
            'diagnoses.*' => ['integer', 'exists:diagnoses,id'],
            'investigations' => ['nullable', 'array'],
            'investigations.*' => ['integer', 'exists:investigations,id'],
            'procedures' => ['nullable', 'array'],
            'procedures.*' => ['integer', 'exists:procedures,id'],
            'advices' => ['nullable', 'array'],
            'advices.*' => ['integer', 'exists:advices,id'],
            'follow_ups' => ['nullable', 'array'],
            'follow_ups.*' => ['integer', 'exists:follow_ups,id'],

            'medicines' => ['nullable', 'array'],
            'medicines.*.medicine_id' => ['required_with:medicines', 'integer', 'exists:medicines,id'],
            'medicines.*.eye' => ['nullable', 'in:OD,OS,OU'],
            'medicines.*.dosage' => ['nullable', 'string', 'max:100'],
            'medicines.*.frequency' => ['nullable', 'string', 'max:100'],
            'medicines.*.duration' => ['nullable', 'string', 'max:100'],
            'medicines.*.instruction' => ['nullable', 'string'],
        ];
    }
}

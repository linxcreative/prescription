<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvestigationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'investigation_code' => ['required', 'string', 'max:50', Rule::unique('investigations', 'investigation_code')->ignore($this->route('investigation'))],
            'investigation_name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

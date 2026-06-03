<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;

class StoreFollowUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'followup_name' => ['required', 'string', 'max:255'],
            'days' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

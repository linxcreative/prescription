<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'advice_text' => ['required', 'string'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}

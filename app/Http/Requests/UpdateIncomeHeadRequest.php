<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class UpdateIncomeHeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', Rule::unique('income_heads', 'name')->ignore($this->route('income_head'))],
            'status' => ['boolean'],
            'total_fee' => ['required', 'numeric', 'min:0'],
            'doctor_share' => ['required', 'numeric', 'min:0'],
            'hospital_share' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $totalFee = (float) $this->input('total_fee', 0);
                $doctorShare = (float) $this->input('doctor_share', 0);
                $hospitalShare = (float) $this->input('hospital_share', 0);

                if (abs(($doctorShare + $hospitalShare) - $totalFee) > 0.01) {
                    $validator->errors()->add(
                        'doctor_share',
                        'Doctor share + Hospital share must equal Total fee.'
                    );
                }
            },
        ];
    }
}

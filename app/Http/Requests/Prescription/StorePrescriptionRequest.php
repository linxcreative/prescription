<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'gender' => ['nullable', 'string', 'max:20'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'clinical_note' => ['nullable', 'string'],
            'followup_date' => ['nullable', 'date'],

            'diagnoses' => ['nullable', 'array'],
            'diagnoses.*' => ['integer', 'exists:diagnoses,id'],
            'investigations' => ['nullable', 'array'],
            'investigations.*' => ['integer', 'exists:investigations,id'],
            'procedures' => ['nullable', 'array'],
            'procedures.*' => ['integer', 'exists:procedures,id'],
            'advices' => ['nullable', 'array'],
            'advices.*' => ['integer', 'exists:advices,id'],

            'medicines' => ['nullable', 'array'],
            'medicines.*.medicine_id' => ['required_with:medicines', 'integer', 'exists:medicines,id'],
            'medicines.*.eye' => ['nullable', 'in:OD,OS,OU,Both'],
            'medicines.*.dosage' => ['nullable', 'string', 'max:100'],
            'medicines.*.frequency' => ['nullable', 'string', 'max:100'],
            'medicines.*.duration' => ['nullable', 'string', 'max:100'],
            'medicines.*.instruction' => ['nullable', 'string'],

            'va_od_unaided' => ['nullable', 'string', 'max:50'],
            'va_od_corrected' => ['nullable', 'string', 'max:50'],
            'va_os_unaided' => ['nullable', 'string', 'max:50'],
            'va_os_corrected' => ['nullable', 'string', 'max:50'],
            'refraction_od_sph' => ['nullable', 'string', 'max:50'],
            'refraction_od_cyl' => ['nullable', 'string', 'max:50'],
            'refraction_od_axis' => ['nullable', 'string', 'max:50'],
            'refraction_od_add' => ['nullable', 'string', 'max:50'],
            'refraction_os_sph' => ['nullable', 'string', 'max:50'],
            'refraction_os_cyl' => ['nullable', 'string', 'max:50'],
            'refraction_os_axis' => ['nullable', 'string', 'max:50'],
            'refraction_os_add' => ['nullable', 'string', 'max:50'],
            'iop_od' => ['nullable', 'string', 'max:50'],
            'iop_os' => ['nullable', 'string', 'max:50'],
            'slit_lamp_findings' => ['nullable', 'string'],
            'fundus_findings' => ['nullable', 'string'],
        ];
    }
}

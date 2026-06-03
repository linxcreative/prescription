<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use App\Models\DoctorCalendar;
use App\Models\DoctorSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'income_head_id' => ['required', 'exists:income_heads,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $doctorId = $this->input('doctor_id');
                $date = $this->input('appointment_date');
                $time = $this->input('appointment_time');

                if (!$doctorId || !$date) {
                    return;
                }

                $dayOfWeek = (int) date('w', strtotime($date));

                $calendar = DoctorCalendar::where('doctor_id', $doctorId)
                    ->where('appointment_date', $date)
                    ->first();

                if ($calendar && $calendar->is_available === false) {
                    $validator->errors()->add('appointment_date', 'Doctor is not available on this date.');
                    return;
                }

                $schedule = DoctorSchedule::where('doctor_id', $doctorId)
                    ->where('day_of_week', $dayOfWeek)
                    ->where('status', true)
                    ->first();

                if ($schedule) {
                    $appointmentCount = Appointment::where('doctor_id', $doctorId)
                        ->where('appointment_date', $date)
                        ->whereIn('status', [Appointment::BOOKED, Appointment::CONFIRMED])
                        ->count();

                    if ($appointmentCount >= $schedule->max_patient) {
                        $validator->errors()->add('appointment_date', 'Doctor has reached maximum patient capacity for this date.');
                        return;
                    }
                }

                if ($time) {
                    $existingSlot = Appointment::where('doctor_id', $doctorId)
                        ->where('appointment_date', $date)
                        ->where('appointment_time', $time)
                        ->whereIn('status', [Appointment::BOOKED, Appointment::CONFIRMED])
                        ->exists();

                    if ($existingSlot) {
                        $validator->errors()->add('appointment_time', 'This time slot is already booked.');
                    }
                }
            },
        ];
    }
}

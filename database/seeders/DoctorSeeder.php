<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = 1;

        $doctor1 = Doctor::create([
            'doctor_code' => 'DOC-001',
            'name' => 'Dr. Sarah Johnson',
            'degree' => 'MBBS, MD (Cardiology)',
            'specialization' => 'Cardiology',
            'mobile' => '01711111111',
            'email' => 'sarah.johnson@example.com',
            'status' => true,
            'created_by' => $adminId,
        ]);

        $doctor2 = Doctor::create([
            'doctor_code' => 'DOC-002',
            'name' => 'Dr. Michael Chen',
            'degree' => 'MBBS, MS (Orthopedics)',
            'specialization' => 'Orthopedics',
            'mobile' => '01722222222',
            'email' => 'michael.chen@example.com',
            'status' => true,
            'created_by' => $adminId,
        ]);

        $doctor3 = Doctor::create([
            'doctor_code' => 'DOC-003',
            'name' => 'Dr. Ayesha Rahman',
            'degree' => 'MBBS, FCPS (Pediatrics)',
            'specialization' => 'Pediatrics',
            'mobile' => '01733333333',
            'email' => 'ayesha.rahman@example.com',
            'status' => true,
            'created_by' => $adminId,
        ]);

        $schedules = [
            [
                'doctor_id' => $doctor1->id,
                'day_of_week' => 'Sunday',
                'start_time' => '10:00:00',
                'end_time' => '14:00:00',
                'max_patient' => 20,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor1->id,
                'day_of_week' => 'Monday',
                'start_time' => '10:00:00',
                'end_time' => '14:00:00',
                'max_patient' => 20,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor1->id,
                'day_of_week' => 'Wednesday',
                'start_time' => '16:00:00',
                'end_time' => '20:00:00',
                'max_patient' => 15,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor2->id,
                'day_of_week' => 'Sunday',
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'max_patient' => 15,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor2->id,
                'day_of_week' => 'Tuesday',
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'max_patient' => 15,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor2->id,
                'day_of_week' => 'Thursday',
                'start_time' => '14:00:00',
                'end_time' => '18:00:00',
                'max_patient' => 12,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor3->id,
                'day_of_week' => 'Monday',
                'start_time' => '10:00:00',
                'end_time' => '16:00:00',
                'max_patient' => 25,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor3->id,
                'day_of_week' => 'Wednesday',
                'start_time' => '10:00:00',
                'end_time' => '16:00:00',
                'max_patient' => 25,
                'status' => true,
            ],
            [
                'doctor_id' => $doctor3->id,
                'day_of_week' => 'Friday',
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'max_patient' => 20,
                'status' => true,
            ],
        ];

        foreach ($schedules as $schedule) {
            DoctorSchedule::create($schedule);
        }
    }
}

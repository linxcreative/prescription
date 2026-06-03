<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = 1;

        Patient::create([
            'patient_code' => 'PAT-001',
            'name' => 'John Smith',
            'mobile' => '01744444444',
            'age' => 35,
            'gender' => 'Male',
            'date_of_birth' => '1989-05-15',
            'address' => '123 Main Street, Dhaka',
            'blood_group' => 'A+',
            'occupation' => 'Engineer',
            'reference' => '',
            'status' => true,
            'created_by' => $adminId,
        ]);

        Patient::create([
            'patient_code' => 'PAT-002',
            'name' => 'Emily Davis',
            'mobile' => '01755555555',
            'age' => 28,
            'gender' => 'Female',
            'date_of_birth' => '1996-08-22',
            'address' => '456 Park Avenue, Dhaka',
            'blood_group' => 'B+',
            'occupation' => 'Teacher',
            'reference' => '',
            'status' => true,
            'created_by' => $adminId,
        ]);

        Patient::create([
            'patient_code' => 'PAT-003',
            'name' => 'Mohammad Ali',
            'mobile' => '01766666666',
            'age' => 45,
            'gender' => 'Male',
            'date_of_birth' => '1979-02-10',
            'address' => '789 Lake Road, Chittagong',
            'blood_group' => 'O+',
            'occupation' => 'Businessman',
            'reference' => '',
            'status' => true,
            'created_by' => $adminId,
        ]);

        Patient::create([
            'patient_code' => 'PAT-004',
            'name' => 'Fatima Begum',
            'mobile' => '01777777777',
            'age' => 32,
            'gender' => 'Female',
            'date_of_birth' => '1992-11-03',
            'address' => '321 Green Road, Dhaka',
            'blood_group' => 'AB+',
            'occupation' => 'Homemaker',
            'reference' => '',
            'status' => true,
            'created_by' => $adminId,
        ]);

        Patient::create([
            'patient_code' => 'PAT-005',
            'name' => 'David Wilson',
            'mobile' => '01788888888',
            'age' => 50,
            'gender' => 'Male',
            'date_of_birth' => '1974-07-18',
            'address' => '654 River View, Sylhet',
            'blood_group' => 'A-',
            'occupation' => 'Doctor',
            'reference' => '',
            'status' => true,
            'created_by' => $adminId,
        ]);
    }
}

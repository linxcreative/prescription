<?php

namespace Database\Seeders;

use App\Models\IncomeHead;
use App\Models\IncomeHeadDetail;
use Illuminate\Database\Seeder;

class IncomeHeadSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = 1;

        $consultancy = IncomeHead::create([
            'name' => 'Consultancy',
            'status' => true,
            'created_by' => $adminId,
        ]);

        IncomeHeadDetail::create([
            'income_head_id' => $consultancy->id,
            'total_fee' => 1000.00,
            'doctor_share' => 700.00,
            'hospital_share' => 300.00,
        ]);

        $followUp = IncomeHead::create([
            'name' => 'Follow Up',
            'status' => true,
            'created_by' => $adminId,
        ]);

        IncomeHeadDetail::create([
            'income_head_id' => $followUp->id,
            'total_fee' => 500.00,
            'doctor_share' => 350.00,
            'hospital_share' => 150.00,
        ]);

        $onlineConsultancy = IncomeHead::create([
            'name' => 'Online Consultancy',
            'status' => true,
            'created_by' => $adminId,
        ]);

        IncomeHeadDetail::create([
            'income_head_id' => $onlineConsultancy->id,
            'total_fee' => 800.00,
            'doctor_share' => 600.00,
            'hospital_share' => 200.00,
        ]);
    }
}

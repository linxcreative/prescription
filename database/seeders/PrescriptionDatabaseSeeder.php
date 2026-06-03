<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PrescriptionDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DiagnosisSeeder::class,
            InvestigationSeeder::class,
            ProcedureSeeder::class,
            MedicineSeeder::class,
            AdviceSeeder::class,
            FollowUpSeeder::class,
        ]);
    }
}

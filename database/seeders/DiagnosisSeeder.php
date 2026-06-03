<?php

namespace Database\Seeders;

use App\Models\Diagnosis;
use Illuminate\Database\Seeder;

class DiagnosisSeeder extends Seeder
{
    public function run(): void
    {
        $diagnoses = [
            ['diagnosis_code' => 'CAT', 'diagnosis_name' => 'Cataract'],
            ['diagnosis_code' => 'POAG', 'diagnosis_name' => 'POAG'],
            ['diagnosis_code' => 'PACG', 'diagnosis_name' => 'PACG'],
            ['diagnosis_code' => 'DRY', 'diagnosis_name' => 'Dry Eye Syndrome'],
            ['diagnosis_code' => 'ALLCONJ', 'diagnosis_name' => 'Allergic Conjunctivitis'],
            ['diagnosis_code' => 'VIRCONJ', 'diagnosis_name' => 'Viral Conjunctivitis'],
            ['diagnosis_code' => 'BACCONJ', 'diagnosis_name' => 'Bacterial Conjunctivitis'],
            ['diagnosis_code' => 'DR', 'diagnosis_name' => 'Diabetic Retinopathy'],
            ['diagnosis_code' => 'HR', 'diagnosis_name' => 'Hypertensive Retinopathy'],
            ['diagnosis_code' => 'ARMD', 'diagnosis_name' => 'ARMD'],
            ['diagnosis_code' => 'KER', 'diagnosis_name' => 'Keratitis'],
            ['diagnosis_code' => 'CORULC', 'diagnosis_name' => 'Corneal Ulcer'],
            ['diagnosis_code' => 'UVE', 'diagnosis_name' => 'Uveitis'],
            ['diagnosis_code' => 'RD', 'diagnosis_name' => 'Retinal Detachment'],
            ['diagnosis_code' => 'MYP', 'diagnosis_name' => 'Myopia'],
            ['diagnosis_code' => 'HYP', 'diagnosis_name' => 'Hypermetropia'],
            ['diagnosis_code' => 'AST', 'diagnosis_name' => 'Astigmatism'],
            ['diagnosis_code' => 'PRE', 'diagnosis_name' => 'Presbyopia'],
            ['diagnosis_code' => 'PTG', 'diagnosis_name' => 'Pterygium'],
            ['diagnosis_code' => 'CHL', 'diagnosis_name' => 'Chalazion'],
            ['diagnosis_code' => 'SQT', 'diagnosis_name' => 'Squint'],
        ];

        foreach ($diagnoses as $d) {
            Diagnosis::create($d);
        }
    }
}

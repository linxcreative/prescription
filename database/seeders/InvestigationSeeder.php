<?php

namespace Database\Seeders;

use App\Models\Investigation;
use Illuminate\Database\Seeder;

class InvestigationSeeder extends Seeder
{
    public function run(): void
    {
        $investigations = [
            ['investigation_code' => 'OCT-M', 'investigation_name' => 'OCT Macula', 'category' => 'Imaging'],
            ['investigation_code' => 'OCT-R', 'investigation_name' => 'OCT RNFL', 'category' => 'Imaging'],
            ['investigation_code' => 'VF', 'investigation_name' => 'Visual Field', 'category' => 'Functional'],
            ['investigation_code' => 'FFA', 'investigation_name' => 'FFA', 'category' => 'Imaging'],
            ['investigation_code' => 'FP', 'investigation_name' => 'Fundus Photography', 'category' => 'Imaging'],
            ['investigation_code' => 'BSCAN', 'investigation_name' => 'B Scan', 'category' => 'Imaging'],
            ['investigation_code' => 'ASCAN', 'investigation_name' => 'A Scan', 'category' => 'Biometry'],
            ['investigation_code' => 'BIO', 'investigation_name' => 'Biometry', 'category' => 'Biometry'],
            ['investigation_code' => 'PACH', 'investigation_name' => 'Pachymetry', 'category' => 'Biometry'],
            ['investigation_code' => 'KER', 'investigation_name' => 'Keratometry', 'category' => 'Biometry'],
            ['investigation_code' => 'CTOP', 'investigation_name' => 'Corneal Topography', 'category' => 'Imaging'],
            ['investigation_code' => 'SMIC', 'investigation_name' => 'Specular Microscopy', 'category' => 'Imaging'],
            ['investigation_code' => 'SCHIR', 'investigation_name' => 'Schirmer Test', 'category' => 'Dry Eye'],
            ['investigation_code' => 'TBUT', 'investigation_name' => 'Tear Breakup Time', 'category' => 'Dry Eye'],
            ['investigation_code' => 'CVT', 'investigation_name' => 'Color Vision Test', 'category' => 'Functional'],
            ['investigation_code' => 'HBA1C', 'investigation_name' => 'HbA1c', 'category' => 'Lab'],
            ['investigation_code' => 'CBC', 'investigation_name' => 'CBC', 'category' => 'Lab'],
        ];

        foreach ($investigations as $i) {
            Investigation::create($i);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Procedure;
use Illuminate\Database\Seeder;

class ProcedureSeeder extends Seeder
{
    public function run(): void
    {
        $procedures = [
            ['procedure_code' => 'PHACO', 'procedure_name' => 'Phaco Surgery'],
            ['procedure_code' => 'SICS', 'procedure_name' => 'SICS'],
            ['procedure_code' => 'YAG', 'procedure_name' => 'YAG Laser Capsulotomy'],
            ['procedure_code' => 'IVI', 'procedure_name' => 'Intravitreal Injection'],
            ['procedure_code' => 'PTG-SURG', 'procedure_name' => 'Pterygium Surgery'],
            ['procedure_code' => 'CHL-SURG', 'procedure_name' => 'Chalazion Surgery'],
            ['procedure_code' => 'CFBR', 'procedure_name' => 'Corneal Foreign Body Removal'],
            ['procedure_code' => 'RET-LASER', 'procedure_name' => 'Retinal Laser'],
            ['procedure_code' => 'TRAB', 'procedure_name' => 'Trabeculectomy'],
            ['procedure_code' => 'VIT', 'procedure_name' => 'Vitrectomy'],
        ];

        foreach ($procedures as $p) {
            Procedure::create($p);
        }
    }
}

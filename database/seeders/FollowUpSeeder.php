<?php

namespace Database\Seeders;

use App\Models\FollowUp;
use Illuminate\Database\Seeder;

class FollowUpSeeder extends Seeder
{
    public function run(): void
    {
        $followUps = [
            ['followup_name' => '3 Days', 'days' => 3],
            ['followup_name' => '7 Days', 'days' => 7],
            ['followup_name' => '15 Days', 'days' => 15],
            ['followup_name' => '1 Month', 'days' => 30],
            ['followup_name' => '2 Months', 'days' => 60],
            ['followup_name' => '3 Months', 'days' => 90],
            ['followup_name' => '6 Months', 'days' => 180],
            ['followup_name' => '1 Year', 'days' => 365],
        ];

        foreach ($followUps as $f) {
            FollowUp::create($f);
        }
    }
}

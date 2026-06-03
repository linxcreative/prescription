<?php

namespace Database\Seeders;

use App\Models\Advice;
use Illuminate\Database\Seeder;

class AdviceSeeder extends Seeder
{
    public function run(): void
    {
        $advices = [
            ['advice_text' => 'Avoid Dust'],
            ['advice_text' => 'Wear Sunglasses'],
            ['advice_text' => 'Control Blood Sugar'],
            ['advice_text' => 'Maintain Eye Hygiene'],
            ['advice_text' => 'Avoid Eye Rubbing'],
            ['advice_text' => 'Use Medicines Regularly'],
            ['advice_text' => 'Emergency Visit If Vision Drops'],
            ['advice_text' => 'Avoid Reading in Dim Light'],
            ['advice_text' => 'Take Frequent Breaks from Screen'],
            ['advice_text' => 'Use Prescribed Glasses Regularly'],
            ['advice_text' => 'Avoid Heavy Lifting'],
            ['advice_text' => 'Keep Head Elevated During Sleep'],
            ['advice_text' => 'Avoid Swimming'],
            ['advice_text' => 'Do Not Drive After Eye Examination'],
            ['advice_text' => 'Report Floaters or Flashes Immediately'],
        ];

        foreach ($advices as $a) {
            Advice::create($a);
        }
    }
}

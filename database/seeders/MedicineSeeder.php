<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            ['generic_name' => 'Timolol Maleate', 'brand_name' => 'Timoptol', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Square'],
            ['generic_name' => 'Latanoprost', 'brand_name' => 'Xalatan', 'strength' => '0.005%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Pfizer'],
            ['generic_name' => 'Brinzolamide', 'brand_name' => 'Azopt', 'strength' => '1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Olopatadine', 'brand_name' => 'Patanol', 'strength' => '0.1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Moxifloxacin', 'brand_name' => 'Vigamox', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Ciprofloxacin', 'brand_name' => 'Ciloxan', 'strength' => '0.3%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Prednisolone Acetate', 'brand_name' => 'Pred Forte', 'strength' => '1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Dexamethasone', 'brand_name' => 'Maxidex', 'strength' => '0.1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Tobramycin', 'brand_name' => 'Tobrex', 'strength' => '0.3%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Fluorometholone', 'brand_name' => 'FML', 'strength' => '0.1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Cyclopentolate', 'brand_name' => 'Cyclogyl', 'strength' => '1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Tropicamide', 'brand_name' => 'Tropicacyl', 'strength' => '1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Popular'],
            ['generic_name' => 'Pilocarpine', 'brand_name' => 'Pilocar', 'strength' => '2%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Novartis'],
            ['generic_name' => 'Carboxymethylcellulose', 'brand_name' => 'Refresh Tears', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Sodium Hyaluronate', 'brand_name' => 'Tears Naturale', 'strength' => '0.1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Acyclovir', 'brand_name' => 'Zovirax', 'strength' => '3%', 'dosage_form' => 'Eye Ointment', 'manufacturer' => 'GSK'],
            ['generic_name' => 'Chloramphenicol', 'brand_name' => 'Chloroptic', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Gentamicin', 'brand_name' => 'Garamycin', 'strength' => '0.3%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Schering'],
            ['generic_name' => 'Ketorolac Tromethamine', 'brand_name' => 'Acular', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Bimatoprost', 'brand_name' => 'Lumigan', 'strength' => '0.03%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Dorzolamide', 'brand_name' => 'Trusopt', 'strength' => '2%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Merck'],
            ['generic_name' => 'Brimonidine', 'brand_name' => 'Alphagan', 'strength' => '0.2%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Allergan'],
            ['generic_name' => 'Loteprednol', 'brand_name' => 'Lotemax', 'strength' => '0.5%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Bausch & Lomb'],
            ['generic_name' => 'Nepafenac', 'brand_name' => 'Nevanac', 'strength' => '0.1%', 'dosage_form' => 'Eye Drop', 'manufacturer' => 'Alcon'],
            ['generic_name' => 'Bevacizumab', 'brand_name' => 'Avastin', 'strength' => '25mg/ml', 'dosage_form' => 'Injection', 'manufacturer' => 'Roche'],
        ];

        foreach ($medicines as $m) {
            Medicine::create($m);
        }
    }
}

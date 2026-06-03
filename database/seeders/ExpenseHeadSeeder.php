<?php

namespace Database\Seeders;

use App\Models\ExpenseHead;
use Illuminate\Database\Seeder;

class ExpenseHeadSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = 1;

        $heads = [
            'Office Rent',
            'Electricity Bill',
            'Internet Bill',
            'Salary',
            'Stationery',
            'Miscellaneous Expense',
        ];

        foreach ($heads as $name) {
            ExpenseHead::create([
                'name' => $name,
                'status' => true,
                'created_by' => $adminId,
            ]);
        }
    }
}

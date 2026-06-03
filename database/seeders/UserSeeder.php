<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Dr. User',
            'email' => 'doctor@example.com',
            'password' => Hash::make('password'),
            'user_type' => 'doctor',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Reception',
            'email' => 'reception@example.com',
            'password' => Hash::make('password'),
            'user_type' => 'receptionist',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Accountant',
            'email' => 'accountant@example.com',
            'password' => Hash::make('password'),
            'user_type' => 'accountant',
            'is_active' => true,
        ]);
    }
}

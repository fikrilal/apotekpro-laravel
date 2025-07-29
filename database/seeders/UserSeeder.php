<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test users for the 3 defined roles from MVP_FEATURES.md
        $users = [
            [
                'name' => 'Admin ApotekPro',
                'email' => 'admin@apotekpro.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Pharmacist ApotekPro', 
                'email' => 'pharmacist@apotekpro.com',
                'password' => Hash::make('pharmacist123'),
                'role' => 'pharmacist',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Customer ApotekPro',
                'email' => 'customer@apotekpro.com', 
                'password' => Hash::make('customer123'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}

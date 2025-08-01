<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ApotekerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apotekerData = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@apotekpro.com',
                'password' => Hash::make('password123'),
                'role' => 'pharmacist',
                'phone' => '081234567890',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'license_number' => 'SIA-001-2024',
            ],
            [
                'name' => 'Dr. Ahmad Rahman',
                'email' => 'ahmad.rahman@apotekpro.com',
                'password' => Hash::make('password123'),
                'role' => 'pharmacist',
                'phone' => '081234567891',
                'address' => 'Jl. Thamrin No. 45, Jakarta Selatan',
                'license_number' => 'SIA-002-2024',
            ],
            [
                'name' => 'Dr. Maria Garcia',
                'email' => 'maria.garcia@apotekpro.com',
                'password' => Hash::make('password123'),
                'role' => 'pharmacist',
                'phone' => '081234567892',
                'address' => 'Jl. Gatot Subroto No. 67, Jakarta Barat',
                'license_number' => 'SIA-003-2024',
            ],
        ];

        foreach ($apotekerData as $data) {
            User::create($data);
        }
    }
} 
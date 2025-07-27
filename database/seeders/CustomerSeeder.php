<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'KdPelanggan' => 'PEL001',
            'NmPelanggan' => 'Ahmad Fauzi',
            'Alamat' => 'Jl. Merdeka No. 15',
            'Kota' => 'Jakarta',
            'Telpon' => '081234567890'
        ]);

        Customer::create([
            'KdPelanggan' => 'PEL002',
            'NmPelanggan' => 'Siti Nurhaliza',
            'Alamat' => 'Jl. Sudirman No. 22',
            'Kota' => 'Bandung',
            'Telpon' => '082345678901'
        ]);

        Customer::create([
            'KdPelanggan' => 'PEL003',
            'NmPelanggan' => 'Budi Prasetyo',
            'Alamat' => 'Jl. Diponegoro No. 8',
            'Kota' => 'Surabaya',
            'Telpon' => '083456789012'
        ]);

        Customer::create([
            'KdPelanggan' => 'PEL004',
            'NmPelanggan' => 'Rina Kartika',
            'Alamat' => 'Jl. Ahmad Yani No. 33',
            'Kota' => 'Medan',
            'Telpon' => '084567890123'
        ]);

        Customer::create([
            'KdPelanggan' => 'PEL005',
            'NmPelanggan' => 'Denny Saputra',
            'Alamat' => 'Jl. Gatot Subroto No. 45',
            'Kota' => 'Semarang',
            'Telpon' => '085678901234'
        ]);
    }
}

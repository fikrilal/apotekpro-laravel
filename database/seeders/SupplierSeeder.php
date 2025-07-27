<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::create([
            'KdSupplier' => 'SUP001',
            'NmSupplier' => 'PT Kimia Farma',
            'Alamat' => 'Jl. Veteran No. 9, Jakarta Pusat',
            'Kota' => 'Jakarta',
            'Telpon' => '021-3841308'
        ]);

        Supplier::create([
            'KdSupplier' => 'SUP002',
            'NmSupplier' => 'PT Kalbe Farma',
            'Alamat' => 'Jl. Letjen Suprapto Kav. 4',
            'Kota' => 'Jakarta',
            'Telpon' => '021-42873888'
        ]);

        Supplier::create([
            'KdSupplier' => 'SUP003',
            'NmSupplier' => 'PT Dexa Medica',
            'Alamat' => 'Jl. Bambang Utoyo No. 138',
            'Kota' => 'Palembang',
            'Telpon' => '0711-710961'
        ]);

        Supplier::create([
            'KdSupplier' => 'SUP004',
            'NmSupplier' => 'PT Sanbe Farma',
            'Alamat' => 'Jl. Raya Lembang KM. 23.3',
            'Kota' => 'Bandung',
            'Telpon' => '022-2786231'
        ]);

        Supplier::create([
            'KdSupplier' => 'SUP005',
            'NmSupplier' => 'PT Pharos Indonesia',
            'Alamat' => 'Jl. Kyai Maja No. 1',
            'Kota' => 'Jakarta',
            'Telpon' => '021-7221570'
        ]);
    }
}

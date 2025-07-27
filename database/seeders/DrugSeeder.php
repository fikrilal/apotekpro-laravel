<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Drug;

class DrugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Drug::create([
            'KdObat' => 'OBT001',
            'NmObat' => 'Paracetamol 500mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 500.00,
            'HargaJual' => 800.00,
            'Stok' => 100,
            'KdSupplier' => 'SUP001'
        ]);

        Drug::create([
            'KdObat' => 'OBT002',
            'NmObat' => 'Amoxicillin 500mg',
            'Jenis' => 'Kapsul',
            'Satuan' => 'Strip',
            'HargaBeli' => 1200.00,
            'HargaJual' => 2000.00,
            'Stok' => 75,
            'KdSupplier' => 'SUP002'
        ]);

        Drug::create([
            'KdObat' => 'OBT003',
            'NmObat' => 'Antasida DOEN',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 300.00,
            'HargaJual' => 500.00,
            'Stok' => 150,
            'KdSupplier' => 'SUP003'
        ]);

        Drug::create([
            'KdObat' => 'OBT004',
            'NmObat' => 'Betadine Solution 60ml',
            'Jenis' => 'Cairan',
            'Satuan' => 'Botol',
            'HargaBeli' => 8000.00,
            'HargaJual' => 12000.00,
            'Stok' => 50,
            'KdSupplier' => 'SUP004'
        ]);

        Drug::create([
            'KdObat' => 'OBT005',
            'NmObat' => 'Vitamin C 1000mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 2000.00,
            'HargaJual' => 3000.00,
            'Stok' => 80,
            'KdSupplier' => 'SUP005'
        ]);

        Drug::create([
            'KdObat' => 'OBT006',
            'NmObat' => 'OBH Combi 60ml',
            'Jenis' => 'Sirup',
            'Satuan' => 'Botol',
            'HargaBeli' => 6000.00,
            'HargaJual' => 9000.00,
            'Stok' => 60,
            'KdSupplier' => 'SUP001'
        ]);

        Drug::create([
            'KdObat' => 'OBT007',
            'NmObat' => 'Ibuprofen 400mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 800.00,
            'HargaJual' => 1200.00,
            'Stok' => 90,
            'KdSupplier' => 'SUP002'
        ]);
    }
}

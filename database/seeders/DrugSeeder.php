<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Drug;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DrugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample drug image
        $sampleImage = 'storage/products/obat1.jpeg';

        $drugs = [
            // Analgesics & Anti-inflammatory
            [
                'KdObat' => 'OBT001',
                'NmObat' => 'Paracetamol 500mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 500.00,
                'HargaJual' => 800.00,
                'Stok' => 100,
                'KdSupplier' => 'SUP001',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(24),
            ],
            [
                'KdObat' => 'OBT002',
                'NmObat' => 'Ibuprofen 400mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 800.00,
                'HargaJual' => 1200.00,
                'Stok' => 90,
                'KdSupplier' => 'SUP002',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(18),
            ],
            [
                'KdObat' => 'OBT003',
                'NmObat' => 'Asam Mefenamat 500mg',
                'Jenis' => 'Kapsul',
                'Satuan' => 'Strip',
                'HargaBeli' => 1200.00,
                'HargaJual' => 1800.00,
                'Stok' => 75,
                'KdSupplier' => 'SUP003',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(20),
            ],

            // Antibiotics
            [
                'KdObat' => 'OBT004',
                'NmObat' => 'Amoxicillin 500mg',
                'Jenis' => 'Kapsul',
                'Satuan' => 'Strip',
                'HargaBeli' => 1200.00,
                'HargaJual' => 2000.00,
                'Stok' => 75,
                'KdSupplier' => 'SUP002',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(15),
            ],
            [
                'KdObat' => 'OBT005',
                'NmObat' => 'Ciprofloxacin 500mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 2500.00,
                'HargaJual' => 4000.00,
                'Stok' => 50,
                'KdSupplier' => 'SUP001',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(12),
            ],

            // Antacids & Digestive
            [
                'KdObat' => 'OBT006',
                'NmObat' => 'Antasida DOEN',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 300.00,
                'HargaJual' => 500.00,
                'Stok' => 150,
                'KdSupplier' => 'SUP003',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(30),
            ],
            [
                'KdObat' => 'OBT007',
                'NmObat' => 'Ranitidin 150mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 1500.00,
                'HargaJual' => 2500.00,
                'Stok' => 60,
                'KdSupplier' => 'SUP004',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(16),
            ],

            // Cough & Cold
            [
                'KdObat' => 'OBT008',
                'NmObat' => 'OBH Combi 60ml',
                'Jenis' => 'Sirup',
                'Satuan' => 'Botol',
                'HargaBeli' => 6000.00,
                'HargaJual' => 9000.00,
                'Stok' => 60,
                'KdSupplier' => 'SUP001',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(22),
            ],
            [
                'KdObat' => 'OBT009',
                'NmObat' => 'Bisolvon 8mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 1800.00,
                'HargaJual' => 2800.00,
                'Stok' => 45,
                'KdSupplier' => 'SUP002',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(14),
            ],

            // Vitamins & Supplements
            [
                'KdObat' => 'OBT010',
                'NmObat' => 'Vitamin C 1000mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 2000.00,
                'HargaJual' => 3000.00,
                'Stok' => 80,
                'KdSupplier' => 'SUP005',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(36),
            ],
            [
                'KdObat' => 'OBT011',
                'NmObat' => 'Vitamin B Complex',
                'Jenis' => 'Kapsul',
                'Satuan' => 'Strip',
                'HargaBeli' => 3500.00,
                'HargaJual' => 5500.00,
                'Stok' => 65,
                'KdSupplier' => 'SUP005',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(28),
            ],
            [
                'KdObat' => 'OBT012',
                'NmObat' => 'Calcium Carbonate 500mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 2800.00,
                'HargaJual' => 4200.00,
                'Stok' => 55,
                'KdSupplier' => 'SUP004',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(32),
            ],

            // External Use
            [
                'KdObat' => 'OBT013',
                'NmObat' => 'Betadine Solution 60ml',
                'Jenis' => 'Cairan',
                'Satuan' => 'Botol',
                'HargaBeli' => 8000.00,
                'HargaJual' => 12000.00,
                'Stok' => 50,
                'KdSupplier' => 'SUP004',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(40),
            ],
            [
                'KdObat' => 'OBT014',
                'NmObat' => 'Salep Kulit 10gr',
                'Jenis' => 'Salep',
                'Satuan' => 'Tube',
                'HargaBeli' => 3500.00,
                'HargaJual' => 5500.00,
                'Stok' => 70,
                'KdSupplier' => 'SUP003',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(26),
            ],

            // Low Stock Items (for testing)
            [
                'KdObat' => 'OBT015',
                'NmObat' => 'Aspirin 100mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 400.00,
                'HargaJual' => 700.00,
                'Stok' => 5,
                'KdSupplier' => 'SUP001',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(8),
            ],
            [
                'KdObat' => 'OBT016',
                'NmObat' => 'Minyak Kayu Putih 30ml',
                'Jenis' => 'Cairan',
                'Satuan' => 'Botol',
                'HargaBeli' => 2500.00,
                'HargaJual' => 4000.00,
                'Stok' => 3,
                'KdSupplier' => 'SUP005',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addMonths(18),
            ],

            // Expiring Soon Items (for testing)
            [
                'KdObat' => 'OBT017',
                'NmObat' => 'Obat Flu 500mg',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 900.00,
                'HargaJual' => 1400.00,
                'Stok' => 25,
                'KdSupplier' => 'SUP002',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addDays(15),
            ],
            [
                'KdObat' => 'OBT018',
                'NmObat' => 'Vitamin D3 1000IU',
                'Jenis' => 'Kapsul',
                'Satuan' => 'Strip',
                'HargaBeli' => 4200.00,
                'HargaJual' => 6500.00,
                'Stok' => 30,
                'KdSupplier' => 'SUP005',
                'img' => $sampleImage,
                'status' => 'active',
                'TanggalKadaluarsa' => Carbon::now()->addDays(25),
            ],

            // Expired Items (for testing)
            [
                'KdObat' => 'OBT019',
                'NmObat' => 'Obat Batuk 60ml',
                'Jenis' => 'Sirup',
                'Satuan' => 'Botol',
                'HargaBeli' => 4500.00,
                'HargaJual' => 7000.00,
                'Stok' => 15,
                'KdSupplier' => 'SUP003',
                'img' => $sampleImage,
                'status' => 'inactive',
                'TanggalKadaluarsa' => Carbon::now()->subDays(30),
            ],
            [
                'KdObat' => 'OBT020',
                'NmObat' => 'Pil KB 21 Tablet',
                'Jenis' => 'Tablet',
                'Satuan' => 'Strip',
                'HargaBeli' => 15000.00,
                'HargaJual' => 25000.00,
                'Stok' => 8,
                'KdSupplier' => 'SUP001',
                'img' => $sampleImage,
                'status' => 'inactive',
                'TanggalKadaluarsa' => Carbon::now()->subDays(15),
            ],
        ];

        foreach ($drugs as $drugData) {
            Drug::updateOrCreate(
                ['KdObat' => $drugData['KdObat']],
                $drugData
            );
        }

        $this->command->info('Drug seeder completed successfully!');
        $this->command->info('Created ' . count($drugs) . ' drugs with various categories and scenarios.');
    }
}

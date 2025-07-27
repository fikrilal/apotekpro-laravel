# 🌱 Database Seeders - ApotekPro

## 📋 Overview

This document covers the database seeding process for ApotekPro, including seeder creation, sample data implementation, and testing strategies for verifying model functionality.

## 🎯 Prerequisites

-   Completed [Database Migrations](./08-MIGRATIONS.md)
-   All database tables created successfully
-   Understanding of Laravel seeder concepts
-   Eloquent models created

## 🌱 Seeding Strategy

### Seeding Order

Due to foreign key dependencies, seeders must run in specific order:

1. **Independent Data** (no foreign key dependencies)

    - Suppliers (`SupplierSeeder`)
    - Customers (`CustomerSeeder`)

2. **Dependent Data** (with foreign key dependencies)
    - Drugs/Medicines (`DrugSeeder`) - depends on suppliers
    - Sales (`SaleSeeder`) - depends on customers and drugs
    - Purchases (`PurchaseSeeder`) - depends on suppliers and drugs

## 🏗️ Creating Seeders

### 1. Supplier Seeder

```powershell
# Create supplier seeder
php artisan make:seeder SupplierSeeder
```

**File**: `database/seeders/SupplierSeeder.php`

```php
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
```

**Why These Suppliers?**

-   Real Indonesian pharmaceutical companies
-   Diverse geographical locations
-   Cover major pharmaceutical distributors
-   Provide realistic test data

### 2. Customer Seeder

```powershell
# Create customer seeder
php artisan make:seeder CustomerSeeder
```

**File**: `database/seeders/CustomerSeeder.php`

```php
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
```

**Customer Data Characteristics**:

-   Indonesian names for localization
-   Diverse cities across Indonesia
-   Realistic phone number patterns
-   Varied address formats

### 3. Drug/Medicine Seeder

```powershell
# Create drug seeder
php artisan make:seeder DrugSeeder
```

**File**: `database/seeders/DrugSeeder.php`

```php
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
```

**Drug Selection Rationale**:

-   Common over-the-counter medications
-   Various drug types (tablet, kapsul, cairan, sirup)
-   Different price ranges for testing
-   Realistic profit margins (60-67% markup)
-   Diverse suppliers to test relationships

## 🔧 Configuring Database Seeder

### Update Main DatabaseSeeder

Edit `database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed pharmacy data in correct order (suppliers first, then drugs)
        $this->call([
            SupplierSeeder::class,
            CustomerSeeder::class,
            DrugSeeder::class,
        ]);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
```

**Key Points**:

-   Order matters due to foreign key dependencies
-   Suppliers must be seeded before drugs
-   Customers can be seeded independently
-   Commented out User factory for future use

## 🚀 Running Seeders

### 1. Run All Seeders

```powershell
# Run all seeders defined in DatabaseSeeder
php artisan db:seed
```

**Expected Output**:

```
INFO  Seeding database.
Database\Seeders\SupplierSeeder ........................... RUNNING
Database\Seeders\SupplierSeeder ........................... 25ms DONE
Database\Seeders\CustomerSeeder ........................... RUNNING
Database\Seeders\CustomerSeeder ........................... 8ms DONE
Database\Seeders\DrugSeeder ................................ RUNNING
Database\Seeders\DrugSeeder ................................ 13ms DONE
```

### 2. Run Specific Seeder

```powershell
# Run only supplier seeder
php artisan db:seed --class=SupplierSeeder

# Run only customer seeder
php artisan db:seed --class=CustomerSeeder

# Run only drug seeder
php artisan db:seed --class=DrugSeeder
```

### 3. Fresh Migration with Seeding

```powershell
# Drop all tables, migrate, and seed
php artisan migrate:fresh --seed
```

## 🧪 Testing Seeded Data

### 1. Verify Data Count

```powershell
# Use Tinker to check data
php artisan tinker
```

```php
// Check record counts
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Drug;

echo "Suppliers: " . Supplier::count();    // Should return: 5
echo "Customers: " . Customer::count();    // Should return: 5
echo "Drugs: " . Drug::count();            // Should return: 7
```

### 2. Test Relationships

```php
// Test supplier-drug relationship
$supplier = Supplier::first();
echo "Supplier: " . $supplier->NmSupplier;
echo "Drugs from this supplier: " . $supplier->drugs->count();

foreach($supplier->drugs as $drug) {
    echo "- " . $drug->NmObat;
}

// Test drug-supplier relationship (reverse)
$drug = Drug::first();
echo "Drug: " . $drug->NmObat;
echo "Supplied by: " . $drug->supplier->NmSupplier;
```

### 3. Verify Data Integrity

```php
// Check all drugs have valid suppliers
$drugsWithoutSupplier = Drug::whereDoesntHave('supplier')->count();
echo "Drugs without supplier: " . $drugsWithoutSupplier; // Should be: 0

// Check price calculations
$drugs = Drug::all();
foreach($drugs as $drug) {
    $margin = $drug->HargaJual - $drug->HargaBeli;
    $marginPercent = ($margin / $drug->HargaBeli) * 100;
    echo $drug->NmObat . " - Margin: " . round($marginPercent, 2) . "%";
}
```

## 📊 Sample Data Analysis

### Supplier Distribution

| Supplier            | City      | Drug Count |
| ------------------- | --------- | ---------- |
| PT Kimia Farma      | Jakarta   | 2          |
| PT Kalbe Farma      | Jakarta   | 2          |
| PT Dexa Medica      | Palembang | 1          |
| PT Sanbe Farma      | Bandung   | 1          |
| PT Pharos Indonesia | Jakarta   | 1          |

### Drug Categories

| Category | Count | Price Range       |
| -------- | ----- | ----------------- |
| Tablet   | 4     | Rp 500 - Rp 3.000 |
| Kapsul   | 1     | Rp 2.000          |
| Cairan   | 1     | Rp 12.000         |
| Sirup    | 1     | Rp 9.000          |

### Price Analysis

| Drug              | Buy Price | Sell Price | Margin % |
| ----------------- | --------- | ---------- | -------- |
| Paracetamol 500mg | Rp 500    | Rp 800     | 60%      |
| Amoxicillin 500mg | Rp 1.200  | Rp 2.000   | 67%      |
| Antasida DOEN     | Rp 300    | Rp 500     | 67%      |
| Betadine Solution | Rp 8.000  | Rp 12.000  | 50%      |
| Vitamin C 1000mg  | Rp 2.000  | Rp 3.000   | 50%      |
| OBH Combi 60ml    | Rp 6.000  | Rp 9.000   | 50%      |
| Ibuprofen 400mg   | Rp 800    | Rp 1.200   | 50%      |

## 🔧 Advanced Seeding Techniques

### 1. Using Model Factories (Future Enhancement)

```php
// Example factory usage (not implemented yet)
Supplier::factory(10)->create();
Customer::factory(50)->create();
Drug::factory(100)->create();
```

### 2. Conditional Seeding

```php
// Only seed if table is empty
public function run(): void
{
    if (Supplier::count() == 0) {
        // Supplier seeding logic
    }
}
```

### 3. Environment-Specific Seeding

```php
// Different data for different environments
public function run(): void
{
    if (app()->environment('local')) {
        // More test data for local development
        $this->seedLargeDataset();
    } else {
        // Minimal data for production
        $this->seedMinimalDataset();
    }
}
```

## ❌ Common Seeding Issues & Solutions

### Issue 1: Foreign Key Constraint Violation

**Error**: `SQLSTATE[23000]: Integrity constraint violation`

**Cause**: Trying to insert drug with non-existent supplier code

**Solution**:

```php
// Ensure suppliers are seeded first
$this->call([
    SupplierSeeder::class,  // Must run before DrugSeeder
    CustomerSeeder::class,
    DrugSeeder::class,
]);
```

### Issue 2: Duplicate Entry Error

**Error**: `SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry`

**Cause**: Seeder run multiple times with same primary keys

**Solution**:

```php
// Use updateOrCreate instead of create
Supplier::updateOrCreate(
    ['KdSupplier' => 'SUP001'],
    [
        'NmSupplier' => 'PT Kimia Farma',
        'Alamat' => 'Jl. Veteran No. 9, Jakarta Pusat',
        'Kota' => 'Jakarta',
        'Telpon' => '021-3841308'
    ]
);
```

### Issue 3: Model Not Found

**Error**: `Class 'App\Models\Supplier' not found`

**Cause**: Model class not imported or doesn't exist

**Solution**:

```php
// Add use statement at top of seeder
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Drug;
```

### Issue 4: Empty Result After Seeding

**Error**: No error, but no data in database

**Cause**: Seeder not registered in DatabaseSeeder

**Solution**:

```php
// Add seeder to DatabaseSeeder::run()
$this->call([
    SupplierSeeder::class,
    CustomerSeeder::class,
    DrugSeeder::class,
]);
```

## 🔍 Seeding Verification Script

Create a comprehensive test script to verify seeding:

**File**: `scripts/verify_seeding.php`

```php
<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Drug;

echo "=== ApotekPro Seeding Verification ===\n\n";

// 1. Count verification
echo "1. Record Counts:\n";
echo "   Suppliers: " . Supplier::count() . " (Expected: 5)\n";
echo "   Customers: " . Customer::count() . " (Expected: 5)\n";
echo "   Drugs: " . Drug::count() . " (Expected: 7)\n\n";

// 2. Relationship verification
echo "2. Relationship Tests:\n";
$supplierWithMostDrugs = Supplier::withCount('drugs')->orderBy('drugs_count', 'desc')->first();
echo "   Supplier with most drugs: " . $supplierWithMostDrugs->NmSupplier . " (" . $supplierWithMostDrugs->drugs_count . " drugs)\n";

$drugsWithoutSupplier = Drug::whereDoesntHave('supplier')->count();
echo "   Drugs without supplier: " . $drugsWithoutSupplier . " (Expected: 0)\n\n";

// 3. Data quality checks
echo "3. Data Quality:\n";
$avgMargin = Drug::selectRaw('AVG(((HargaJual - HargaBeli) / HargaBeli) * 100) as avg_margin')->first()->avg_margin;
echo "   Average profit margin: " . round($avgMargin, 2) . "%\n";

$minStock = Drug::min('Stok');
$maxStock = Drug::max('Stok');
echo "   Stock range: " . $minStock . " - " . $maxStock . " units\n\n";

echo "✅ Seeding verification completed!\n";
```

## 📊 Seeding Summary

| Component | Records | Status              | Relationships   |
| --------- | ------- | ------------------- | --------------- |
| Suppliers | 5       | ✅ Complete         | → 7 drugs       |
| Customers | 5       | ✅ Complete         | Independent     |
| Drugs     | 7       | ✅ Complete         | ← 5 suppliers   |
| **Total** | **17**  | ✅ **All Complete** | ✅ **Verified** |

## ✅ Completion Checklist

-   [x] Supplier seeder created and tested
-   [x] Customer seeder created and tested
-   [x] Drug seeder created and tested
-   [x] DatabaseSeeder configured with correct order
-   [x] All seeders run successfully
-   [x] Foreign key relationships verified
-   [x] Data integrity confirmed
-   [x] Record counts validated
-   [x] Sample data analysis completed
-   [x] Verification script created

## 🔗 Next Steps

After completing database seeding:

1. Proceed to [Eloquent Models](./11-MODELS.md)
2. Implement [Model Relationships](./10-MODEL-RELATIONSHIPS.md)
3. Build [Controllers](./12-CONTROLLERS.md)
4. Create [Validation Rules](./14-VALIDATION.md)

## 📚 References

-   [Laravel Seeding Documentation](https://laravel.com/docs/10.x/seeding)
-   [Database Testing](https://laravel.com/docs/10.x/database-testing)
-   [Eloquent Relationships](https://laravel.com/docs/10.x/eloquent-relationships)

---

**Created**: July 27, 2025  
**Status**: ✅ Complete  
**Previous**: [Database Migrations](./08-MIGRATIONS.md)  
**Next**: [Model Relationships](./10-MODEL-RELATIONSHIPS.md)

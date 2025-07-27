# 🗄️ Database Migrations - ApotekPro

## 📋 Overview

This document covers the complete database migration process for ApotekPro, including table creation, foreign key relationships, and migration ordering for proper dependency management.

## 🎯 Prerequisites

-   Completed [Database Design](./07-DATABASE-DESIGN.md)
-   Laravel project setup with database connection
-   Understanding of Laravel migration concepts

## 📊 Migration Strategy

### Migration Order

Due to foreign key dependencies, migrations must be created and run in specific order:

1. **Independent Tables** (no foreign keys)

    - `tabel_supplier`
    - `tabel_pelanggan`
    - `users` (Laravel default)
    - `sessions`

2. **Dependent Tables** (with foreign keys)
    - `tabel_obat` (references `tabel_supplier`)
    - `penjualan` (references `tabel_pelanggan`)
    - `pembelian` (references `tabel_supplier`)
    - `penjualan_detail` (references `penjualan` and `tabel_obat`)
    - `pembelian_detail` (references `pembelian` and `tabel_obat`)

## 🏗️ Creating Migrations

### 1. Session Table Migration

```powershell
# Create sessions table for database session storage
php artisan session:table
```

**Generated File**: `2025_07_27_145457_create_sessions_table.php`

### 2. Supplier Table Migration

```powershell
# Create supplier table migration
php artisan make:migration create_tabel_supplier_table
```

**File**: `database/migrations/2025_07_27_145941_create_tabel_supplier_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tabel_supplier', function (Blueprint $table) {
            $table->string('KdSupplier')->primary(); // Supplier Code (Primary Key)
            $table->string('NmSupplier'); // Supplier Name
            $table->text('Alamat'); // Address
            $table->string('Kota'); // City
            $table->string('Telpon'); // Phone Number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_supplier');
    }
};
```

### 3. Customer Table Migration

```powershell
# Create customer table migration
php artisan make:migration create_tabel_pelanggan_table
```

**File**: `database/migrations/2025_07_27_145950_create_tabel_pelanggan_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tabel_pelanggan', function (Blueprint $table) {
            $table->string('KdPelanggan')->primary(); // Customer Code (Primary Key)
            $table->string('NmPelanggan'); // Customer Name
            $table->text('Alamat'); // Address
            $table->string('Kota'); // City
            $table->string('Telpon'); // Phone Number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_pelanggan');
    }
};
```

### 4. Sales Table Migration

```powershell
# Create sales table migration
php artisan make:migration create_penjualan_table
```

**File**: `database/migrations/2025_07_27_145958_create_penjualan_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->string('NoPenjualan')->primary(); // Sales Number (Primary Key)
            $table->date('TglPenjualan'); // Sales Date
            $table->string('KdPelanggan'); // Customer Code (Foreign Key)
            $table->decimal('TotalHarga', 12, 2); // Total Price
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('KdPelanggan')->references('KdPelanggan')->on('tabel_pelanggan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
```

### 5. Sales Detail Table Migration

```powershell
# Create sales detail table migration
php artisan make:migration create_penjualan_detail_table
```

**File**: `database/migrations/2025_07_27_150008_create_penjualan_detail_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->id(); // Auto-increment ID
            $table->string('NoPenjualan'); // Sales Number (Foreign Key)
            $table->string('KdObat'); // Drug Code (Foreign Key)
            $table->integer('Jumlah'); // Quantity
            $table->decimal('HargaJual', 10, 2); // Selling Price per unit
            $table->decimal('Subtotal', 12, 2); // Subtotal (Quantity * Price)
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('NoPenjualan')->references('NoPenjualan')->on('penjualan');
            $table->foreign('KdObat')->references('KdObat')->on('tabel_obat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan_detail');
    }
};
```

### 6. Purchase Table Migration

```powershell
# Create purchase table migration
php artisan make:migration create_pembelian_table
```

**File**: `database/migrations/2025_07_27_150029_create_pembelian_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('NoPembelian')->primary(); // Purchase Number (Primary Key)
            $table->date('TglPembelian'); // Purchase Date
            $table->string('KdSupplier'); // Supplier Code (Foreign Key)
            $table->decimal('TotalHarga', 12, 2); // Total Price
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('KdSupplier')->references('KdSupplier')->on('tabel_supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
```

### 7. Purchase Detail Table Migration

```powershell
# Create purchase detail table migration
php artisan make:migration create_pembelian_detail_table
```

**File**: `database/migrations/2025_07_27_150041_create_pembelian_detail_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembelian_detail', function (Blueprint $table) {
            $table->id(); // Auto-increment ID
            $table->string('NoPembelian'); // Purchase Number (Foreign Key)
            $table->string('KdObat'); // Drug Code (Foreign Key)
            $table->integer('Jumlah'); // Quantity
            $table->decimal('HargaBeli', 10, 2); // Purchase Price per unit
            $table->decimal('Subtotal', 12, 2); // Subtotal (Quantity * Price)
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('NoPembelian')->references('NoPembelian')->on('pembelian');
            $table->foreign('KdObat')->references('KdObat')->on('tabel_obat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian_detail');
    }
};
```

### 8. Drug/Medicine Table Migration

```powershell
# Create drug table migration
php artisan make:migration create_tabel_obat_table
```

**File**: `database/migrations/2025_07_27_150100_create_tabel_obat_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tabel_obat', function (Blueprint $table) {
            $table->string('KdObat')->primary(); // Drug Code (Primary Key)
            $table->string('NmObat'); // Drug Name
            $table->string('Jenis'); // Type/Category
            $table->string('Satuan'); // Unit of Measure
            $table->decimal('HargaBeli', 10, 2); // Purchase Price
            $table->decimal('HargaJual', 10, 2); // Selling Price
            $table->integer('Stok'); // Stock Quantity
            $table->string('KdSupplier'); // Supplier Code (Foreign Key)
            $table->enum('status', ['active', 'inactive'])->default('active'); // Drug status (MVP requirement)
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('KdSupplier')->references('KdSupplier')->on('tabel_supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_obat');
    }
};
```

## 🔧 Migration Execution Order Issue

### Problem Encountered

During development, we encountered foreign key constraint errors due to incorrect migration execution order. The `tabel_obat` table was being created before `tabel_supplier`, causing foreign key constraint failures.

### Solution Applied

Migration files were renamed to ensure proper execution order by modifying timestamps:

**Original problematic order:**

```
2025_07_27_145941_create_tabel_supplier_table.php
2025_07_27_145950_create_tabel_pelanggan_table.php
2025_07_27_145958_create_penjualan_table.php
2025_07_27_150008_create_penjualan_detail_table.php
2025_07_27_150029_create_pembelian_table.php
2025_07_27_150041_create_pembelian_detail_table.php
2025_07_27_150100_create_tabel_obat_table.php  ← Problem: Created after detail tables
```

**Corrected order (by renaming files):**

```
2025_07_27_145941_create_tabel_supplier_table.php     ← Base table first
2025_07_27_145950_create_tabel_pelanggan_table.php    ← Base table first
2025_07_27_149900_create_tabel_obat_table.php         ← Renamed to run before transactions
2025_07_27_150000_create_penjualan_table.php          ← Transaction tables
2025_07_27_150010_create_penjualan_detail_table.php   ← Detail tables last
2025_07_27_150020_create_pembelian_table.php          ← Transaction tables
2025_07_27_150030_create_pembelian_detail_table.php   ← Detail tables last
```

## 🗄️ Running Migrations

### 1. Check Migration Status

```powershell
# Check current migration status
php artisan migrate:status
```

**Expected Output:**

```
Migration name .................................................. Batch / Status
2014_10_12_000000_create_users_table ............................ [1] Ran
2014_10_12_100000_create_password_reset_tokens_table ............ [1] Ran
2019_08_19_000000_create_failed_jobs_table ...................... [1] Ran
2019_12_14_000001_create_personal_access_tokens_table ........... [1] Ran
2025_07_27_145457_create_sessions_table ......................... [1] Ran
2025_07_27_145941_create_tabel_supplier_table ................... [2] Ran
2025_07_27_145950_create_tabel_pelanggan_table .................. [2] Ran
2025_07_27_149900_create_tabel_obat_table ....................... [2] Ran
2025_07_27_150000_create_penjualan_table ........................ [2] Ran
2025_07_27_150010_create_penjualan_detail_table ................. [2] Ran
2025_07_27_150020_create_pembelian_table ........................ [2] Ran
2025_07_27_150030_create_pembelian_detail_table ................. [2] Ran
```

### 2. Run All Migrations

```powershell
# Run all pending migrations
php artisan migrate
```

**Expected Output:**

```
Migrating: 2025_07_27_145941_create_tabel_supplier_table
Migrated:  2025_07_27_145941_create_tabel_supplier_table (89.45ms)
Migrating: 2025_07_27_145950_create_tabel_pelanggan_table
Migrated:  2025_07_27_145950_create_tabel_pelanggan_table (76.23ms)
Migrating: 2025_07_27_149900_create_tabel_obat_table
Migrated:  2025_07_27_149900_create_tabel_obat_table (95.67ms)
Migrating: 2025_07_27_150000_create_penjualan_table
Migrated:  2025_07_27_150000_create_penjualan_table (78.34ms)
Migrating: 2025_07_27_150010_create_penjualan_detail_table
Migrated:  2025_07_27_150010_create_penjualan_detail_table (112.89ms)
Migrating: 2025_07_27_150020_create_pembelian_table
Migrated:  2025_07_27_150020_create_pembelian_table (67.45ms)
Migrating: 2025_07_27_150030_create_pembelian_detail_table
Migrated:  2025_07_27_150030_create_pembelian_detail_table (98.76ms)
```

### 3. Verify Database Structure

```powershell
# Connect to database and verify tables
php artisan tinker
```

```php
// In Tinker, check if tables exist
Schema::hasTable('tabel_supplier');        // Should return: true
Schema::hasTable('tabel_pelanggan');       // Should return: true
Schema::hasTable('tabel_obat');            // Should return: true
Schema::hasTable('penjualan');             // Should return: true
Schema::hasTable('penjualan_detail');      // Should return: true
Schema::hasTable('pembelian');             // Should return: true
Schema::hasTable('pembelian_detail');      // Should return: true
```

## 🔍 Database Schema Verification

### Using Database Client

Connect to your database using phpMyAdmin or any MySQL client and verify:

**Tables Created:**

-   `tabel_supplier`
-   `tabel_pelanggan`
-   `tabel_obat`
-   `penjualan`
-   `penjualan_detail`
-   `pembelian`
-   `pembelian_detail`
-   `sessions`
-   `migrations`

**Foreign Key Constraints:**

-   `tabel_obat.KdSupplier` → `tabel_supplier.KdSupplier`
-   `penjualan.KdPelanggan` → `tabel_pelanggan.KdPelanggan`
-   `penjualan_detail.NoPenjualan` → `penjualan.NoPenjualan`
-   `penjualan_detail.KdObat` → `tabel_obat.KdObat`
-   `pembelian.KdSupplier` → `tabel_supplier.KdSupplier`
-   `pembelian_detail.NoPembelian` → `pembelian.NoPembelian`
-   `pembelian_detail.KdObat` → `tabel_obat.KdObat`

## 🔄 Migration Management Commands

### Useful Migration Commands

```powershell
# Check migration status
php artisan migrate:status

# Run migrations
php artisan migrate

# Rollback last migration batch
php artisan migrate:rollback

# Rollback specific number of migration batches
php artisan migrate:rollback --step=2

# Reset all migrations (drop all tables)
php artisan migrate:reset

# Refresh migrations (reset + migrate)
php artisan migrate:refresh

# Fresh migration (drop all tables + migrate)
php artisan migrate:fresh

# Show SQL for migrations without running
php artisan migrate --pretend
```

## ❌ Common Migration Issues & Solutions

### Issue 1: Foreign Key Constraint Error

**Error**: `SQLSTATE[HY000]: General error: 1215 Cannot add foreign key constraint`

**Causes**:

-   Referenced table doesn't exist yet
-   Referenced column has different data type
-   Referenced column doesn't have an index

**Solutions**:

```powershell
# Check migration order
php artisan migrate:status

# If order is wrong, rollback and fix
php artisan migrate:rollback
# Rename migration files to correct order
# Re-run migrations
php artisan migrate
```

### Issue 2: Table Already Exists

**Error**: `SQLSTATE[42S01]: Base table or view already exists`

**Solution**:

```powershell
# Check which tables exist
php artisan migrate:status

# If needed, drop specific table manually or use fresh migration
php artisan migrate:fresh
```

### Issue 3: Migration File Naming

**Error**: Migrations running in wrong order

**Solution**:

```powershell
# Rename migration files with correct timestamps
# Format: YYYY_MM_DD_HHMMSS_migration_name.php

# Example renaming:
mv 2025_07_27_150100_create_tabel_obat_table.php 2025_07_27_149900_create_tabel_obat_table.php
```

### Issue 4: Rollback Issues with Foreign Keys

**Error**: Cannot drop table due to foreign key constraints

**Solution**:

```sql
-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Drop tables in reverse dependency order
DROP TABLE IF EXISTS pembelian_detail;
DROP TABLE IF EXISTS penjualan_detail;
DROP TABLE IF EXISTS pembelian;
DROP TABLE IF EXISTS penjualan;
DROP TABLE IF EXISTS tabel_obat;
DROP TABLE IF EXISTS tabel_pelanggan;
DROP TABLE IF EXISTS tabel_supplier;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
```

## 📊 Migration Summary

| Migration                       | Purpose                 | Dependencies          | Status      |
| ------------------------------- | ----------------------- | --------------------- | ----------- |
| `create_sessions_table`         | User sessions           | None                  | ✅ Complete |
| `create_tabel_supplier_table`   | Supplier master data    | None                  | ✅ Complete |
| `create_tabel_pelanggan_table`  | Customer master data    | None                  | ✅ Complete |
| `create_tabel_obat_table`       | Drug/medicine inventory | tabel_supplier        | ✅ Complete |
| `create_penjualan_table`        | Sales transactions      | tabel_pelanggan       | ✅ Complete |
| `create_penjualan_detail_table` | Sales line items        | penjualan, tabel_obat | ✅ Complete |
| `create_pembelian_table`        | Purchase orders         | tabel_supplier        | ✅ Complete |
| `create_pembelian_detail_table` | Purchase line items     | pembelian, tabel_obat | ✅ Complete |

## ✅ Completion Checklist

-   [x] All migration files created with proper naming
-   [x] Foreign key relationships defined correctly
-   [x] Migration execution order resolved
-   [x] Database tables created successfully
-   [x] Foreign key constraints working
-   [x] Migration status verified
-   [x] Database schema matches design
-   [x] All table structures validated

## 🔗 Next Steps

After completing migrations:

1. Proceed to [Database Seeders](./09-SEEDERS.md)
2. Create [Eloquent Models](./11-MODELS.md)
3. Implement [Model Relationships](./10-MODEL-RELATIONSHIPS.md)
4. Build [Controllers](./12-CONTROLLERS.md)

## 📚 References

-   [Laravel Migration Documentation](https://laravel.com/docs/10.x/migrations)
-   [Laravel Schema Builder](https://laravel.com/docs/10.x/migrations#creating-tables)
-   [Foreign Key Constraints](https://laravel.com/docs/10.x/migrations#foreign-key-constraints)

---

**Created**: July 27, 2025  
**Status**: ✅ Complete  
**Previous**: [Database Design](./07-DATABASE-DESIGN.md)  
**Next**: [Database Seeders](./09-SEEDERS.md)

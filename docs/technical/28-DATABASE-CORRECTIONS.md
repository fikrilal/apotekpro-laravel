# 🗄️ Database Schema Corrections & Real Implementation

## Overview

This document describes the actual database schema implementation for ApotekPro, including corrections made during development to align with the real database structure versus the initial documentation.

## Schema Evolution

### Initial Design vs Implementation

The initial database schema documentation included enhanced fields that were not implemented in the actual migrations. This section documents the real table structures and the corrections made.

## Actual Table Structures

### 1. **pembelian** (Purchase Orders)

**Migration File**: `2025_07_27_150029_create_pembelian_table.php`

```sql
CREATE TABLE pembelian (
    Nota VARCHAR(255) PRIMARY KEY,           -- Purchase Receipt Number
    TglNota DATE NOT NULL,                   -- Transaction Date
    KdSupplier VARCHAR(255) NOT NULL,        -- Supplier Code (FK)
    Diskon DECIMAL(10,2) DEFAULT 0,          -- Discount Amount
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    FOREIGN KEY (KdSupplier) REFERENCES tabel_supplier(KdSupplier)
);
```

**Fields NOT Implemented** (from documentation):

-   `user_id` - User who created the purchase
-   `total_before_discount` - Subtotal before discount
-   `total_after_discount` - Final total after discount
-   `status` - Purchase order status
-   `notes` - Purchase notes

### 2. **pembelian_detail** (Purchase Line Items)

**Migration File**: `2025_07_27_150041_create_pembelian_detail_table.php`

```sql
CREATE TABLE pembelian_detail (
    Nota VARCHAR(255) NOT NULL,              -- Purchase Receipt Number (FK)
    KdObat VARCHAR(255) NOT NULL,            -- Drug Code (FK)
    Jumlah INTEGER NOT NULL,                 -- Quantity Purchased
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    PRIMARY KEY (Nota, KdObat),
    FOREIGN KEY (Nota) REFERENCES pembelian(Nota),
    FOREIGN KEY (KdObat) REFERENCES tabel_obat(KdObat)
);
```

**Fields NOT Implemented** (from documentation):

-   `detail_id` - Auto-increment detail ID
-   `harga_satuan` - Unit purchase price
-   `subtotal` - Line total (quantity × unit_price)

### 3. **tabel_obat** (Drug Catalog)

**Existing Table Structure** (from original system):

```sql
CREATE TABLE tabel_obat (
    KdObat VARCHAR(10) PRIMARY KEY,          -- Drug Code
    NmObat VARCHAR(100) NOT NULL,            -- Drug Name
    Jenis VARCHAR(50) NOT NULL,              -- Type/Category
    Satuan VARCHAR(20) NOT NULL,             -- Unit of Measure
    HargaBeli DECIMAL(10,2) NOT NULL,        -- Purchase Price
    HargaJual DECIMAL(10,2) NOT NULL,        -- Selling Price
    Stok INT NOT NULL DEFAULT 0,             -- Stock Quantity
    KdSupplier VARCHAR(10) NOT NULL,         -- Supplier Code
    TanggalKadaluarsa DATE,                  -- Expiry Date
    -- Other existing fields...
);
```

## Model Corrections Made

### 1. Purchase Model (`app/Models/Purchase.php`)

**Before (Incorrect)**:

```php
protected $fillable = [
    'Nota', 'TglNota', 'KdSupplier', 'user_id', 'Diskon',
    'total_before_discount', 'total_after_discount', 'status', 'notes',
];

protected $casts = [
    'TglNota' => 'date',
    'Diskon' => 'decimal:2',
    'total_before_discount' => 'decimal:2',
    'total_after_discount' => 'decimal:2',
];
```

**After (Corrected)**:

```php
protected $fillable = [
    'Nota',
    'TglNota',
    'KdSupplier',
    'Diskon',
];

protected $casts = [
    'TglNota' => 'date',
    'Diskon' => 'decimal:2',
];
```

### 2. PurchaseDetail Model (`app/Models/PurchaseDetail.php`)

**Before (Incorrect)**:

```php
protected $fillable = [
    'Nota', 'KdObat', 'Jumlah', 'harga_satuan', 'subtotal',
];

protected $casts = [
    'Jumlah' => 'integer',
    'harga_satuan' => 'decimal:2',
    'subtotal' => 'decimal:2',
];
```

**After (Corrected)**:

```php
protected $fillable = [
    'Nota',
    'KdObat',
    'Jumlah',
];

protected $casts = [
    'Jumlah' => 'integer',
];
```

## Controller Logic Corrections

### ReportController Sales Report

**Issue**: Original code attempted to use non-existent columns like `purchase_date`, `total_amount`, `harga_satuan`.

**Solution**: Updated to use actual database columns and calculate totals dynamically.

**Before (Incorrect)**:

```php
$purchasesQuery = Purchase::with(['supplier', 'purchaseDetails.drug'])
    ->whereBetween('purchase_date', [$startDate, $endDate]);

$totalAmount = $purchasesQuery->sum('total_amount');

$topDrugs = DB::table('purchase_details')
    ->select(DB::raw('SUM(purchase_details.quantity * purchase_details.unit_price) as total_value'))
    // ...
```

**After (Corrected)**:

```php
$purchasesQuery = Purchase::with(['supplier', 'purchaseDetails.drug'])
    ->whereBetween('TglNota', [$startDate, $endDate]);

// Calculate total amount dynamically
$totalAmount = 0;
foreach ($allPurchases as $purchase) {
    $subtotal = $purchase->purchaseDetails->sum(function ($detail) {
        return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
    });
    $totalAmount += $subtotal - ($purchase->Diskon ?? 0);
}

$topDrugs = DB::table('pembelian_detail')
    ->join('tabel_obat', 'pembelian_detail.KdObat', '=', 'tabel_obat.KdObat')
    ->select(DB::raw('SUM(pembelian_detail.Jumlah * tabel_obat.HargaBeli) as total_value'))
    // ...
```

## Calculation Logic Implementation

### Purchase Total Calculation

Since the database doesn't store calculated totals, we implement dynamic calculations:

```php
/**
 * Calculate total for a purchase order
 * Formula: (Σ(Jumlah × HargaBeli)) - Diskon
 */
public function calculatePurchaseTotal(Purchase $purchase): float
{
    $subtotal = $purchase->purchaseDetails->sum(function ($detail) {
        return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
    });

    return $subtotal - ($purchase->Diskon ?? 0);
}
```

### Performance Considerations

**Eager Loading**: Essential to prevent N+1 queries

```php
$purchases = Purchase::with(['supplier', 'purchaseDetails.drug'])
    ->whereBetween('TglNota', [$startDate, $endDate])
    ->get();
```

**Query Optimization**: Use database aggregation where possible

```php
$topDrugs = DB::table('pembelian_detail')
    ->join('pembelian', 'pembelian_detail.Nota', '=', 'pembelian.Nota')
    ->join('tabel_obat', 'pembelian_detail.KdObat', '=', 'tabel_obat.KdObat')
    ->select('tabel_obat.NmObat', 'tabel_obat.KdObat',
        DB::raw('SUM(pembelian_detail.Jumlah) as total_quantity'),
        DB::raw('SUM(pembelian_detail.Jumlah * tabel_obat.HargaBeli) as total_value'))
    ->whereBetween('pembelian.TglNota', [$startDate, $endDate])
    ->groupBy('tabel_obat.KdObat', 'tabel_obat.NmObat')
    ->orderBy('total_value', 'desc')
    ->take(5)
    ->get();
```

## Common Errors and Solutions

### 1. Column Not Found Errors

**Error**: `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'purchase_date'`

**Root Cause**: Using English column names when database uses Indonesian names.

**Solution**: Always use actual database column names:

-   `purchase_date` → `TglNota`
-   `supplier_id` → `KdSupplier`
-   `total_amount` → Calculate dynamically

### 2. Missing Relationship Data

**Error**: `Trying to get property 'HargaBeli' of non-object`

**Root Cause**: Not eager loading relationships.

**Solution**: Always eager load required relationships:

```php
Purchase::with(['supplier', 'purchaseDetails.drug'])->get();
```

### 3. Calculation Inconsistencies

**Issue**: Different total calculations in different parts of the application.

**Solution**: Centralize calculation logic in model accessors:

```php
// In Purchase model
public function getTotalAmountAttribute()
{
    $subtotal = $this->purchaseDetails->sum(function ($detail) {
        return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
    });

    return $subtotal - ($this->Diskon ?? 0);
}
```

## Best Practices Learned

### 1. Documentation vs Implementation Alignment

-   Always verify actual database structure before coding
-   Update documentation to match implementation reality
-   Use migrations as the source of truth for table structure

### 2. Error-Resistant Coding

```php
// Always use null coalescing for optional fields
$price = $detail->drug->HargaBeli ?? 0;
$discount = $purchase->Diskon ?? 0;

// Check for relationship existence
if ($purchase->purchaseDetails->isNotEmpty()) {
    // Perform calculations
}
```

### 3. Consistent Naming Conventions

-   Use actual database column names in queries
-   Create meaningful aliases for calculated fields
-   Document any naming convention mappings

### 4. Query Performance

```php
// Good: Single query with aggregation
$stats = DB::table('pembelian')
    ->select(
        DB::raw('COUNT(*) as total_orders'),
        DB::raw('SUM(/* calculation */) as total_amount')
    )
    ->whereBetween('TglNota', [$start, $end])
    ->first();

// Avoid: Multiple queries in loops
foreach ($purchases as $purchase) {
    $total = DB::table('pembelian_detail')
        ->where('Nota', $purchase->Nota)
        ->sum(/* calculation */); // N+1 query problem
}
```

## Future Enhancements

### Recommended Database Improvements

1. **Add Calculated Fields**: Store `subtotal`, `total_amount` to avoid runtime calculations
2. **Add Indexes**: Improve query performance on date and supplier filters
3. **Add Audit Fields**: Track creation/modification users and timestamps

### Suggested Migration for Enhanced Schema

```php
// Migration: add_calculated_fields_to_pembelian_table.php
Schema::table('pembelian', function (Blueprint $table) {
    $table->decimal('subtotal', 12, 2)->nullable();
    $table->decimal('total_amount', 12, 2)->nullable();
    $table->unsignedInteger('user_id')->nullable();
    $table->enum('status', ['pending', 'received', 'cancelled'])->default('pending');
    $table->text('notes')->nullable();
});

Schema::table('pembelian_detail', function (Blueprint $table) {
    $table->decimal('unit_price', 10, 2)->nullable();
    $table->decimal('line_total', 12, 2)->nullable();
});
```

---

**Document Created**: July 29, 2025  
**Version**: 1.0.0  
**Purpose**: Document real implementation vs initial design  
**Status**: Active Reference

> ⚠️ **Important**: Always verify database structure before implementing new features. Use `DESCRIBE table_name` or check migration files for accurate column information.

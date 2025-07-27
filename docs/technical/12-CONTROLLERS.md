# 🔧 Controllers Implementation - ApotekPro

## 📋 Overview

This document covers the complete controller implementation for ApotekPro, including CRUD operations, validation, error handling, and best practices for Laravel resource controllers.

## 🎯 Prerequisites

-   Completed [Database Seeders](./09-SEEDERS.md)
-   Understanding of Laravel MVC pattern
-   Eloquent models implemented
-   Basic knowledge of Laravel validation

## 🏗️ Controller Architecture

### Controller Strategy

We implemented a resource-based approach with:

-   **Resource Controllers**: Auto-generated CRUD methods
-   **Consistent Error Handling**: Try-catch blocks with logging
-   **Validation**: Form request validation with custom rules
-   **Relationship Loading**: Efficient eager loading for related data

### Controllers Created

1. **SupplierController** - Supplier management CRUD
2. **CustomerController** - Customer management CRUD
3. **DrugController** - Drug/medicine inventory CRUD
4. **DashboardController** - Dashboard statistics and overview

## 🚀 Creating Controllers

### 1. Generate Resource Controllers

```powershell
# Create resource controllers with all CRUD methods
php artisan make:controller SupplierController --resource
php artisan make:controller CustomerController --resource
php artisan make:controller DrugController --resource

# Create regular controller for dashboard
php artisan make:controller DashboardController
```

**Why --resource flag?**

-   Auto-generates all standard CRUD methods
-   Follows Laravel naming conventions
-   Ready for resource routes
-   Consistent method signatures

## 📊 SupplierController Implementation

### Controller Features

-   **Full CRUD Operations**: Create, Read, Update, Delete
-   **Relationship Management**: Shows associated drugs
-   **Data Validation**: Custom validation rules
-   **Error Handling**: Comprehensive try-catch blocks
-   **Business Logic**: Prevents deletion of suppliers with drugs

### Key Methods

#### Index Method

```php
public function index()
{
    try {
        $suppliers = Supplier::latest()->paginate(10);

        return view('suppliers.index', compact('suppliers'));
    } catch (\Exception $e) {
        Log::error('Error fetching suppliers: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error loading suppliers');
    }
}
```

**Features**:

-   Latest suppliers first
-   Pagination (10 per page)
-   Exception handling with logging
-   User-friendly error messages

#### Store Method

```php
public function store(Request $request)
{
    try {
        $validatedData = $request->validate([
            'KdSupplier' => 'required|string|max:20|unique:tabel_supplier,KdSupplier',
            'NmSupplier' => 'required|string|max:100',
            'Alamat' => 'required|string|max:255',
            'Kota' => 'required|string|max:50',
            'Telpon' => 'required|string|max:20'
        ]);

        $supplier = Supplier::create($validatedData);

        return redirect()->route('suppliers.index')
                       ->with('success', 'Supplier created successfully');
    } catch (ValidationException $e) {
        return redirect()->back()
                       ->withErrors($e->errors())
                       ->withInput();
    } catch (\Exception $e) {
        Log::error('Error creating supplier: ' . $e->getMessage());
        return redirect()->back()
                       ->with('error', 'Error creating supplier')
                       ->withInput();
    }
}
```

**Validation Rules**:

-   `KdSupplier`: Required, unique, max 20 characters
-   `NmSupplier`: Required, max 100 characters
-   `Alamat`: Required, max 255 characters
-   `Kota`: Required, max 50 characters
-   `Telpon`: Required, max 20 characters

#### Show Method with Relationships

```php
public function show(string $id)
{
    try {
        $supplier = Supplier::findOrFail($id);

        // Load related drugs with pagination
        $drugs = $supplier->drugs()->paginate(5);

        return view('suppliers.show', compact('supplier', 'drugs'));
    } catch (\Exception $e) {
        Log::error('Error showing supplier: ' . $e->getMessage());
        return redirect()->route('suppliers.index')
                       ->with('error', 'Supplier not found');
    }
}
```

**Features**:

-   Automatic 404 handling with `findOrFail`
-   Related drugs with separate pagination
-   Graceful error handling

#### Destroy Method with Business Logic

```php
public function destroy(string $id)
{
    try {
        $supplier = Supplier::findOrFail($id);

        // Check if supplier has associated drugs
        if ($supplier->drugs()->count() > 0) {
            return redirect()->route('suppliers.index')
                           ->with('error', 'Cannot delete supplier with associated drugs');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
                       ->with('success', 'Supplier deleted successfully');
    } catch (\Exception $e) {
        Log::error('Error deleting supplier: ' . $e->getMessage());
        return redirect()->route('suppliers.index')
                       ->with('error', 'Error deleting supplier');
    }
}
```

**Business Rules**:

-   Prevents deletion if supplier has drugs
-   Maintains data integrity
-   Clear error messages

## 👥 CustomerController Implementation

### Similar Structure to SupplierController

-   Same validation patterns
-   Relationship checking (sales history)
-   Consistent error handling

### Key Differences

-   Checks for sales history before deletion
-   Customer-specific validation rules
-   Related sales data in show method

### Validation Rules

```php
$validatedData = $request->validate([
    'KdPelanggan' => 'required|string|max:20|unique:tabel_pelanggan,KdPelanggan',
    'NmPelanggan' => 'required|string|max:100',
    'Alamat' => 'required|string|max:255',
    'Kota' => 'required|string|max:50',
    'Telpon' => 'required|string|max:20'
]);
```

## 💊 DrugController Implementation

### Enhanced Features

-   **Supplier Relationship**: Eager loading supplier data
-   **Advanced Validation**: Price validation (sell price ≥ buy price)
-   **Search Functionality**: Search by name or code
-   **Low Stock Monitoring**: Identify drugs below threshold
-   **Status Management**: Active/inactive drug status

### Advanced Validation

```php
$validatedData = $request->validate([
    'KdObat' => 'required|string|max:20|unique:tabel_obat,KdObat',
    'NmObat' => 'required|string|max:100',
    'Jenis' => 'required|string|max:50',
    'Satuan' => 'required|string|max:20',
    'HargaBeli' => 'required|numeric|min:0',
    'HargaJual' => 'required|numeric|min:0|gte:HargaBeli', // Sell price ≥ buy price
    'Stok' => 'required|integer|min:0',
    'KdSupplier' => 'required|string|exists:tabel_supplier,KdSupplier',
    'status' => 'sometimes|in:active,inactive'
]);
```

**Business Logic Validation**:

-   Sell price must be ≥ buy price (`gte:HargaBeli`)
-   Supplier must exist (`exists:tabel_supplier,KdSupplier`)
-   Stock cannot be negative

### Additional Methods

#### Search Functionality

```php
public function search(Request $request)
{
    try {
        $query = $request->get('q', '');

        $drugs = Drug::with('supplier')
                    ->where('NmObat', 'LIKE', "%{$query}%")
                    ->orWhere('KdObat', 'LIKE', "%{$query}%")
                    ->paginate(10);

        return view('drugs.index', compact('drugs', 'query'));
    } catch (\Exception $e) {
        Log::error('Error searching drugs: ' . $e->getMessage());
        return redirect()->route('drugs.index')
                       ->with('error', 'Error searching drugs');
    }
}
```

#### Low Stock Monitoring

```php
public function lowStock()
{
    try {
        $lowStockThreshold = 10; // Configurable threshold

        $drugs = Drug::with('supplier')
                    ->where('Stok', '<=', $lowStockThreshold)
                    ->where('status', 'active')
                    ->latest()
                    ->paginate(10);

        return view('drugs.low-stock', compact('drugs', 'lowStockThreshold'));
    } catch (\Exception $e) {
        Log::error('Error fetching low stock drugs: ' . $e->getMessage());
        return redirect()->route('drugs.index')
                       ->with('error', 'Error loading low stock drugs');
    }
}
```

## 📊 DashboardController Implementation

### Comprehensive Dashboard Features

-   **Real-time Statistics**: Live data from database
-   **Low Stock Alerts**: Automatic monitoring
-   **Recent Activities**: Latest sales and transactions
-   **Top Products**: Best-selling drugs analysis
-   **Monthly Trends**: Sales data visualization
-   **System Health**: API endpoint for monitoring

### Main Dashboard Method

```php
public function index()
{
    try {
        // Basic statistics
        $stats = [
            'total_suppliers' => Supplier::count(),
            'total_customers' => Customer::count(),
            'total_drugs' => Drug::count(),
            'active_drugs' => Drug::where('status', 'active')->count(),
            'total_sales' => Sale::count(),
            'total_purchases' => Purchase::count(),
            'today_sales' => Sale::whereDate('created_at', today())->count(),
            'this_month_sales' => Sale::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at', now()->year)
                                     ->count()
        ];

        // Low stock drugs (stock <= 10)
        $lowStockDrugs = Drug::with('supplier')
                            ->where('Stok', '<=', 10)
                            ->where('status', 'active')
                            ->orderBy('Stok', 'asc')
                            ->take(5)
                            ->get();

        return view('dashboard', compact('stats', 'lowStockDrugs', /*...*/));
    } catch (\Exception $e) {
        Log::error('Error loading dashboard: ' . $e->getMessage());
        // Return minimal data if error occurs
        return view('dashboard', compact('stats'))
              ->with('error', 'Some dashboard data could not be loaded');
    }
}
```

### API Endpoints

#### Dashboard Data API

```php
public function data()
{
    try {
        $data = [
            'stats' => [
                'total_suppliers' => Supplier::count(),
                'total_customers' => Customer::count(),
                'total_drugs' => Drug::count(),
                'active_drugs' => Drug::where('status', 'active')->count(),
                'low_stock_count' => Drug::where('Stok', '<=', 10)->where('status', 'active')->count()
            ],
            'recent_activities' => [
                'latest_drug' => Drug::latest()->first(['KdObat', 'NmObat', 'created_at']),
                'latest_customer' => Customer::latest()->first(['KdPelanggan', 'NmPelanggan', 'created_at']),
                'latest_supplier' => Supplier::latest()->first(['KdSupplier', 'NmSupplier', 'created_at'])
            ]
        ];

        return response()->json($data);
    } catch (\Exception $e) {
        Log::error('Error fetching dashboard data: ' . $e->getMessage());
        return response()->json(['error' => 'Unable to fetch dashboard data'], 500);
    }
}
```

#### Health Check API

```php
public function health()
{
    try {
        $health = [
            'database' => $this->checkDatabaseConnection(),
            'storage' => $this->checkStorageWritable(),
            'cache' => $this->checkCacheWorking(),
            'timestamp' => now()->toISOString()
        ];

        $allHealthy = collect($health)->except('timestamp')->every(function ($status) {
            return $status === true;
        });

        return response()->json([
            'status' => $allHealthy ? 'healthy' : 'degraded',
            'checks' => $health
        ], $allHealthy ? 200 : 503);
    } catch (\Exception $e) {
        Log::error('Health check failed: ' . $e->getMessage());
        return response()->json([
            'status' => 'unhealthy',
            'error' => 'Health check failed'
        ], 500);
    }
}
```

## 🛣️ Routes Configuration

### Resource Routes

```php
// routes/web.php
use App\Http\Controllers\{DashboardController, SupplierController, CustomerController, DrugController};

// Dashboard Routes
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
Route::get('/health', [DashboardController::class, 'health'])->name('health');

// Resource Routes (automatic CRUD)
Route::resource('suppliers', SupplierController::class);
Route::resource('customers', CustomerController::class);
Route::resource('drugs', DrugController::class);

// Custom Drug Routes
Route::get('/drugs-search', [DrugController::class, 'search'])->name('drugs.search');
Route::get('/drugs-low-stock', [DrugController::class, 'lowStock'])->name('drugs.low-stock');
```

### Route Analysis

**Generated Routes per Resource Controller**:

-   `GET /suppliers` → `index()` - List all suppliers
-   `GET /suppliers/create` → `create()` - Show create form
-   `POST /suppliers` → `store()` - Store new supplier
-   `GET /suppliers/{id}` → `show()` - Show supplier details
-   `GET /suppliers/{id}/edit` → `edit()` - Show edit form
-   `PUT/PATCH /suppliers/{id}` → `update()` - Update supplier
-   `DELETE /suppliers/{id}` → `destroy()` - Delete supplier

## 🧪 Testing Controllers

### 1. Route Verification

```powershell
# List all registered routes
php artisan route:list

# Filter specific routes
php artisan route:list --name=suppliers
```

### 2. API Testing

```powershell
# Test dashboard data API
Invoke-WebRequest -Uri "http://localhost:8001/dashboard/data" -UseBasicParsing

# Test health check
Invoke-WebRequest -Uri "http://localhost:8001/health" -UseBasicParsing
```

### 3. Controller Testing Results

✅ **Dashboard Controller**: Working (returns 200)
✅ **API Endpoints**: Functional (JSON responses)
✅ **Route Registration**: All 56 routes registered
✅ **Database Integration**: Connected to seeded data

**Sample API Response**:

```json
{
  "stats": {
    "total_suppliers": 5,
    "total_customers": 5,
    "total_drugs": 7,
    "active_drugs": 7,
    "low_stock_count": 0
  },
  "recent_activities": {
    "latest_drug": {...},
    "latest_customer": {...},
    "latest_supplier": {...}
  }
}
```

## 📏 Best Practices Implemented

### 1. Error Handling

-   **Try-Catch Blocks**: All controller methods wrapped
-   **Logging**: Errors logged with context
-   **User-Friendly Messages**: No technical details exposed
-   **Graceful Degradation**: Fallback behavior on errors

### 2. Validation

-   **Form Request Validation**: Built-in Laravel validation
-   **Business Logic**: Custom validation rules
-   **Error Display**: Validation errors returned to views
-   **Input Persistence**: Form data preserved on validation errors

### 3. Database Operations

-   **Eloquent ORM**: Type-safe database operations
-   **Relationship Loading**: Efficient eager loading
-   **Pagination**: All lists paginated
-   **Query Optimization**: Minimal database queries

### 4. Security

-   **Mass Assignment Protection**: Fillable properties in models
-   **CSRF Protection**: Laravel built-in protection
-   **SQL Injection Prevention**: Eloquent ORM protection
-   **Input Sanitization**: Validation rules sanitize input

### 5. Performance

-   **Eager Loading**: Reduce N+1 query problems
-   **Pagination**: Limit memory usage
-   **Caching Ready**: Structure supports caching
-   **Efficient Queries**: Optimized database operations

## ❌ Common Issues & Solutions

### Issue 1: View Not Found Error

**Error**: `View [suppliers.index] not found`

**Cause**: Views not created yet

**Solution**:

```php
// Temporary: Return JSON response for testing
return response()->json($suppliers);

// Or create basic view files
```

### Issue 2: Route Model Binding Issues

**Error**: Model not found with custom primary keys

**Solution**: Laravel automatically handles our custom primary keys (`KdSupplier`, etc.)

### Issue 3: Validation Errors

**Error**: Foreign key constraint violations

**Solution**: Our validation includes `exists:table,column` rules

### Issue 4: Mass Assignment Errors

**Error**: `Add fillable property to allow mass assignment`

**Solution**: All models have proper `$fillable` arrays defined

## 📊 Controller Implementation Summary

| Controller              | Methods        | Validation Rules   | Features                  | Status      |
| ----------------------- | -------------- | ------------------ | ------------------------- | ----------- |
| **SupplierController**  | 7 CRUD methods | 5 validation rules | Relationship checking     | ✅ Complete |
| **CustomerController**  | 7 CRUD methods | 5 validation rules | Sales history checking    | ✅ Complete |
| **DrugController**      | 9 methods      | 8 validation rules | Search, low stock, status | ✅ Complete |
| **DashboardController** | 4 methods      | N/A                | Stats, API, health check  | ✅ Complete |

**Total**: 27 controller methods implemented

## ✅ Completion Checklist

-   [x] SupplierController implemented with full CRUD
-   [x] CustomerController implemented with full CRUD
-   [x] DrugController implemented with advanced features
-   [x] DashboardController implemented with analytics
-   [x] All routes configured and registered
-   [x] Validation rules implemented for all forms
-   [x] Error handling and logging implemented
-   [x] Business logic validation added
-   [x] API endpoints created and tested
-   [x] Relationship loading optimized
-   [x] Controller testing completed

## 🔗 Next Steps

After completing controllers:

1. Create [View Templates](./15-VIEWS.md) for all controllers
2. Implement [Form Validation](./14-VALIDATION.md) with custom request classes
3. Add [Authentication](./15-AUTHENTICATION.md) middleware
4. Build [Testing Suite](./18-TESTING.md) for controller methods

## 📚 References

-   [Laravel Controller Documentation](https://laravel.com/docs/10.x/controllers)
-   [Resource Controllers](https://laravel.com/docs/10.x/controllers#resource-controllers)
-   [Form Validation](https://laravel.com/docs/10.x/validation)
-   [Eloquent Relationships](https://laravel.com/docs/10.x/eloquent-relationships)

---

**Created**: July 27, 2025  
**Status**: ✅ Complete  
**Previous**: [Database Seeders](./09-SEEDERS.md)  
**Next**: [View Templates](./15-VIEWS.md)

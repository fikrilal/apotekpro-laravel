# J.620100.021.02 - Menerapkan Akses Basis Data

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk mengimplementasikan akses basis data yang efisien dan aman dalam aplikasi. Meliputi penerapan ORM, query optimization, relationship management, migration, dan database transaction handling untuk memastikan integritas dan performa data.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan koneksi database yang aman dan efisien
-   ✅ Menggunakan ORM untuk operasi database yang optimal
-   ✅ Menerapkan relationship antar tabel dengan tepat
-   ✅ Mengimplementasikan migration dan seeding untuk version control
-   ✅ Menangani transaction dan error handling dengan baik
-   ✅ Mengoptimalkan query untuk performa yang maksimal

## 🗄️ **Implementasi Database Access di ApotekPro**

### **1. Database Configuration & Connection**

#### **🔧 Database Configuration**

**📂 Bukti Implementasi:**

-   **File**: `config/database.php` (lines 46-75)
-   **File**: `.env` (lines 11-16)

```php
// config/database.php
'mysql' => [
    'driver' => 'mysql',
    'url' => env('DATABASE_URL'),
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'unix_socket' => env('DB_SOCKET', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'prefix_indexes' => true,
    'strict' => true,
    'engine' => null,
    'options' => extension_loaded('pdo_mysql') ? array_filter([
        PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
    ]) : [],
],
```

**🔑 Penjelasan Konfigurasi:**

-   **Charset UTF8MB4**: Support untuk emoji dan karakter khusus
-   **Strict Mode**: Validasi data yang ketat
-   **Connection Pooling**: Optimasi koneksi database
-   **SSL Support**: Keamanan koneksi database

### **2. Eloquent ORM Implementation**

#### **📊 Model Structure dengan Relationships**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/Drug.php` (lines 1-60)

```php
// app/Models/Drug.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Drug extends Model
{
    use HasFactory, SoftDeletes;

    // MASS ASSIGNMENT PROTECTION
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'stok',
        'kategori_id',
        'TanggalKadaluarsa'
    ];

    // AUTOMATIC TYPE CASTING
    protected $casts = [
        'harga' => 'decimal:2',
        'TanggalKadaluarsa' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * BELONGS TO RELATIONSHIP
     * Setiap drug belongs to satu category
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    /**
     * HAS MANY RELATIONSHIP
     * Satu drug bisa ada di banyak purchase items
     */
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * QUERY SCOPES - Reusable query conditions
     */
    public function scopeAvailable($query)
    {
        return $query->where('stok', '>', 0);
    }

    public function scopeExpired($query)
    {
        return $query->where('TanggalKadaluarsa', '<', now());
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('kategori_id', $categoryId);
    }

    /**
     * BUSINESS LOGIC METHODS
     */
    public function isAvailable()
    {
        return $this->stok > 0;
    }

    public function isExpired()
    {
        return $this->TanggalKadaluarsa && $this->TanggalKadaluarsa->isPast();
    }
}
```

#### **👥 User Model dengan Advanced Relationships**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/User.php` (lines 1-70)

```php
// app/Models/User.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * ONE-TO-MANY RELATIONSHIP
     * Satu user bisa memiliki banyak purchases
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * HAS MANY THROUGH RELATIONSHIP
     * User memiliki banyak drugs melalui purchases
     */
    public function purchasedDrugs()
    {
        return $this->hasManyThrough(
            Drug::class,
            PurchaseItem::class,
            'purchase_id', // Foreign key di purchase_items table
            'id',          // Foreign key di drugs table
            'id',          // Local key di users table
            'drug_id'      // Local key di purchase_items table
        )->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
         ->where('purchases.user_id', $this->id);
    }

    /**
     * QUERY SCOPES untuk filtering users
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeWithPurchases($query)
    {
        return $query->with(['purchases' => function($q) {
            $q->with('items.drug');
        }]);
    }
}
```

### **3. Database Migrations - Schema Management**

#### **📋 Create Tables Migration**

**📂 Bukti Implementasi:**

-   **File**: `database/migrations/2024_01_15_create_drugs_table.php`

```php
// database/migrations/2024_01_15_create_drugs_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * MEMBUAT STRUKTUR TABEL DENGAN CONSTRAINT
     */
    public function up(): void
    {
        Schema::create('drugs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi');
            $table->decimal('harga', 10, 2); // Precision untuk currency
            $table->integer('stok')->default(0);

            // FOREIGN KEY CONSTRAINT
            $table->foreignId('kategori_id')
                  ->constrained('categories')
                  ->onDelete('cascade');

            $table->date('TanggalKadaluarsa')->nullable();

            // INDEXING untuk performance
            $table->index('nama');
            $table->index('kategori_id');
            $table->index('TanggalKadaluarsa');

            // SOFT DELETES
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drugs');
    }
};
```

#### **🔗 Relationship Tables Migration**

**📂 Bukti Implementasi:**

-   **File**: `database/migrations/2024_01_20_create_purchase_items_table.php`

```php
// database/migrations/2024_01_20_create_purchase_items_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();

            // FOREIGN KEYS dengan CASCADE
            $table->foreignId('purchase_id')
                  ->constrained('purchases')
                  ->onDelete('cascade');

            $table->foreignId('drug_id')
                  ->constrained('drugs')
                  ->onDelete('cascade');

            $table->integer('quantity');
            $table->decimal('price', 10, 2); // Harga saat pembelian
            $table->decimal('subtotal', 10, 2); // Calculated field

            // COMPOSITE INDEX untuk optimasi query
            $table->index(['purchase_id', 'drug_id']);
            $table->index('drug_id');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
```

### **4. Query Builder & Raw SQL Implementation**

#### **📈 Complex Queries dengan Query Builder**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/ReportController.php` (lines 20-60)

```php
// app/Http/Controllers/ReportController.php
public function salesReport(Request $request)
{
    $startDate = $request->input('start_date', now()->startOfMonth());
    $endDate = $request->input('end_date', now()->endOfMonth());

    // COMPLEX QUERY dengan JOIN dan AGGREGATION
    $salesData = DB::table('purchases')
        ->join('purchase_items', 'purchases.id', '=', 'purchase_items.purchase_id')
        ->join('drugs', 'purchase_items.drug_id', '=', 'drugs.id')
        ->join('categories', 'drugs.kategori_id', '=', 'categories.id')
        ->select([
            'categories.nama as category_name',
            'drugs.nama as drug_name',
            DB::raw('SUM(purchase_items.quantity) as total_quantity'),
            DB::raw('SUM(purchase_items.subtotal) as total_revenue'),
            DB::raw('AVG(purchase_items.price) as avg_price'),
            DB::raw('COUNT(DISTINCT purchases.id) as total_orders')
        ])
        ->whereBetween('purchases.created_at', [$startDate, $endDate])
        ->where('purchases.status', 'completed')
        ->groupBy('categories.id', 'drugs.id')
        ->orderByDesc('total_revenue')
        ->get();

    return $salesData;
}

/**
 * OPTIMIZED QUERY untuk dashboard stats
 */
public function getDashboardStats()
{
    // MENGGUNAKAN RAW SQL untuk performance
    $stats = DB::select("
        SELECT
            (SELECT COUNT(*) FROM drugs WHERE stok > 0) as available_drugs,
            (SELECT COUNT(*) FROM drugs WHERE TanggalKadaluarsa < CURDATE()) as expired_drugs,
            (SELECT SUM(total_amount) FROM purchases WHERE status = 'completed' AND MONTH(created_at) = MONTH(CURDATE())) as monthly_revenue,
            (SELECT COUNT(*) FROM purchases WHERE status = 'completed' AND DATE(created_at) = CURDATE()) as daily_orders
    ");

    return $stats[0];
}
```

### **5. Database Transactions & Error Handling**

#### **💳 Transaction Implementation**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/PurchaseService.php` (lines 30-80)

```php
// app/Services/PurchaseService.php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

public function createPurchase($userId, $items, $paymentData)
{
    // DATABASE TRANSACTION untuk data consistency
    return DB::transaction(function () use ($userId, $items, $paymentData) {
        try {
            // Step 1: Validasi stok sebelum pembelian
            foreach ($items as $item) {
                $drug = Drug::lockForUpdate() // PESSIMISTIC LOCKING
                           ->find($item['drug_id']);

                if (!$drug || $drug->stok < $item['quantity']) {
                    throw new \Exception("Stok tidak mencukupi untuk {$drug->nama}");
                }
            }

            // Step 2: Calculate total amount
            $totalAmount = collect($items)->sum(function ($item) {
                $drug = Drug::find($item['drug_id']);
                return $drug->harga * $item['quantity'];
            });

            // Step 3: Create purchase record
            $purchase = Purchase::create([
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => $paymentData['method']
            ]);

            // Step 4: Create purchase items dan update stok
            foreach ($items as $item) {
                $drug = Drug::find($item['drug_id']);

                // Buat purchase item
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'drug_id' => $item['drug_id'],
                    'quantity' => $item['quantity'],
                    'price' => $drug->harga,
                    'subtotal' => $drug->harga * $item['quantity']
                ]);

                // Update stok menggunakan ATOMIC operation
                $drug->decrement('stok', $item['quantity']);
            }

            // Step 5: Update purchase status
            $purchase->update(['status' => 'completed']);

            // LOG successful transaction
            Log::info("Purchase created successfully", [
                'purchase_id' => $purchase->id,
                'user_id' => $userId,
                'total_amount' => $totalAmount
            ]);

            return $purchase;

        } catch (\Exception $e) {
            // LOG error untuk debugging
            Log::error("Purchase creation failed", [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'items' => $items
            ]);

            // Re-throw exception untuk rollback transaction
            throw $e;
        }
    }, 3); // Retry 3 kali jika deadlock
}
```

### **6. Database Optimization & Indexing**

#### **⚡ Query Optimization Techniques**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/DrugController.php` (lines 15-50)

```php
// app/Http/Controllers/DrugController.php

public function index(Request $request)
{
    // EAGER LOADING untuk menghindari N+1 problem
    $query = Drug::with(['category:id,nama'])
                 ->select(['id', 'nama', 'harga', 'stok', 'kategori_id', 'TanggalKadaluarsa']);

    // CONDITIONAL FILTERING
    if ($request->filled('category')) {
        $query->byCategory($request->category);
    }

    if ($request->filled('search')) {
        // FULL TEXT SEARCH optimization
        $query->where(function($q) use ($request) {
            $search = $request->search;
            $q->where('nama', 'LIKE', "%{$search}%")
              ->orWhere('deskripsi', 'LIKE', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        switch ($request->status) {
            case 'available':
                $query->available();
                break;
            case 'expired':
                $query->expired();
                break;
            case 'low_stock':
                $query->where('stok', '<=', 10);
                break;
        }
    }

    // PAGINATION dengan optimization
    $drugs = $query->orderBy('nama')
                  ->paginate(15)
                  ->withQueryString(); // Preserve query parameters

    return view('drugs.index', compact('drugs'));
}

/**
 * BULK OPERATIONS untuk efficiency
 */
public function bulkUpdateStock(Request $request)
{
    $updates = $request->input('updates');

    // BATCH UPDATE menggunakan CASE WHEN
    $cases = [];
    $ids = [];

    foreach ($updates as $update) {
        $cases[] = "WHEN id = {$update['id']} THEN {$update['stok']}";
        $ids[] = $update['id'];
    }

    $casesString = implode(' ', $cases);
    $idsString = implode(',', $ids);

    // SINGLE QUERY untuk multiple updates
    DB::update("
        UPDATE drugs
        SET stok = CASE {$casesString} END,
            updated_at = NOW()
        WHERE id IN ({$idsString})
    ");

    return response()->json(['message' => 'Stock updated successfully']);
}
```

### **7. Database Seeding & Factories**

#### **🌱 Database Seeding Implementation**

**📂 Bukti Implementasi:**

-   **File**: `database/seeders/DrugSeeder.php`

```php
// database/seeders/DrugSeeder.php
<?php

namespace Database\Seeders;

use App\Models\Drug;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DrugSeeder extends Seeder
{
    public function run(): void
    {
        // DISABLE foreign key checks untuk seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // TRUNCATE table untuk fresh data
        Drug::truncate();

        // BATCH INSERT untuk performance
        $categories = Category::all();

        $drugs = [
            [
                'nama' => 'Paracetamol 500mg',
                'deskripsi' => 'Obat pereda nyeri dan penurun demam',
                'harga' => 5000.00,
                'stok' => 100,
                'kategori_id' => $categories->where('nama', 'Analgesik')->first()->id,
                'TanggalKadaluarsa' => now()->addYear(2),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama' => 'Amoxicillin 250mg',
                'deskripsi' => 'Antibiotik untuk infeksi bakteri',
                'harga' => 8000.00,
                'stok' => 75,
                'kategori_id' => $categories->where('nama', 'Antibiotik')->first()->id,
                'TanggalKadaluarsa' => now()->addMonths(18),
                'created_at' => now(),
                'updated_at' => now()
            ],
            // ... more drugs
        ];

        // CHUNK INSERT untuk memory efficiency
        collect($drugs)->chunk(50)->each(function ($chunk) {
            Drug::insert($chunk->toArray());
        });

        // RE-ENABLE foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
```

## 🛠️ **Latihan Praktis**

### **1. Complex Query Challenge**

Buat query untuk laporan penjualan per kategori dengan filtering:

```php
// Implementasikan query yang menampilkan:
// - Total penjualan per kategori
// - Drug terlaris dalam kategori
// - Profit margin per kategori
// - Trend penjualan bulanan
```

### **2. Transaction Optimization**

Optimalkan proses checkout untuk multiple items:

```php
// Implementasikan:
// - Bulk stock validation
// - Atomic stock updates
// - Error recovery mechanism
// - Performance monitoring
```

### **3. Database Performance Tuning**

Analisis dan optimasi query yang lambat:

```php
// Gunakan:
// - EXPLAIN untuk query analysis
// - Index optimization
// - Query caching strategies
// - Connection pooling
```

---

**💡 Kesimpulan:** Implementasi database access di ApotekPro mendemonstrasikan penggunaan Eloquent ORM yang optimal, query optimization, transaction handling yang aman, dan relationship management yang efisien untuk memastikan performa dan integritas data.

**🎯 Poin Pembelajaran Utama:**

-   **Eloquent ORM** menyederhanakan database operations tanpa mengorbankan performa
-   **Query Optimization** melalui eager loading, indexing, dan selective columns
-   **Transaction Management** memastikan data consistency dan error recovery
-   **Relationship Design** yang efisien mengoptimalkan data retrieval
-   **Migration System** memberikan version control untuk database schema

# J.620100.018.02 - Mengimplementasikan Pemrograman Berorientasi Objek

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk mengimplementasikan prinsip-prinsip pemrograman berorientasi objek (OOP) dalam pengembangan aplikasi. Meliputi penerapan konsep encapsulation, inheritance, polymorphism, abstraction, serta penggunaan design patterns yang tepat untuk menciptakan kode yang maintainable, reusable, dan scalable.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan konsep class dan object dengan tepat
-   ✅ Menerapkan encapsulation untuk data protection dan information hiding
-   ✅ Menggunakan inheritance untuk code reusability dan hierarchy
-   ✅ Mengimplementasikan polymorphism untuk flexible code design
-   ✅ Menerapkan abstraction untuk simplification dan modularity
-   ✅ Menggunakan design patterns yang sesuai dengan kebutuhan
-   ✅ Membuat struktur kode yang maintainable dan extensible

## 🏗️ **Implementasi OOP di ApotekPro**

### **1. Class dan Object Implementation**

#### **📊 Model Classes - Active Record Pattern**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/Drug.php` (lines 1-45)
-   **File**: `app/Models/User.php` (lines 1-60)
-   **File**: `app/Models/Category.php` (lines 1-25)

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

    /**
     * The attributes that are mass assignable.
     * Demonstrasi ENCAPSULATION - protected data access
     */
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'stok',
        'kategori_id',
        'TanggalKadaluarsa'
    ];

    /**
     * The attributes that should be cast.
     * Demonstrasi TYPE SAFETY dalam OOP
     */
    protected $casts = [
        'harga' => 'decimal:2',
        'TanggalKadaluarsa' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relationship method - demonstrasi ASSOCIATION
     * Menerapkan konsep HAS-A relationship
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    /**
     * Accessor method - demonstrasi ENCAPSULATION
     * Mengontrol cara data diakses dari luar class
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Scope method - demonstrasi METHOD CHAINING
     * Membuat query builder yang reusable
     */
    public function scopeAvailable($query)
    {
        return $query->where('stok', '>', 0);
    }

    /**
     * Business logic method - demonstrasi ENCAPSULATION
     * Menyembunyikan kompleksitas logika bisnis
     */
    public function isExpired()
    {
        return $this->TanggalKadaluarsa &&
               $this->TanggalKadaluarsa->isPast();
    }

    /**
     * Method untuk mengurangi stok - demonstrasi DATA INTEGRITY
     */
    public function reduceStock($quantity)
    {
        if ($this->stok >= $quantity) {
            $this->decrement('stok', $quantity);
            return true;
        }
        return false;
    }
}
```

#### **👤 User Model dengan Role-based Behavior**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/User.php` (lines 1-80)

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

    /**
     * ENCAPSULATION - protected attributes
     */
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
     * POLYMORPHISM - Different behavior based on role
     * Mendemonstrasikan konsep role-based behavior
     */
    public function getDashboardRoute()
    {
        return match($this->role) {
            'admin' => '/admin/dashboard',
            'pharmacist' => '/dashboard',
            'customer' => '/customer/dashboard',
            default => '/home'
        };
    }

    /**
     * ENCAPSULATION - Check user permissions
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * POLYMORPHISM - Role-specific capabilities
     */
    public function canManageUsers()
    {
        return $this->role === 'admin';
    }

    public function canManageDrugs()
    {
        return in_array($this->role, ['admin', 'pharmacist']);
    }

    public function canMakePurchases()
    {
        return $this->role === 'customer';
    }

    /**
     * RELATIONSHIP - One-to-Many
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
```

### **2. Inheritance Implementation**

#### **🔧 Base Controller - Template Method Pattern**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/Controller.php` (lines 1-30)
-   **File**: `app/Http/Controllers/BaseController.php` (lines 1-60)

```php
// app/Http/Controllers/BaseController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * BASE CLASS - demonstrasi INHERITANCE
 * Menyediakan common functionality untuk semua controllers
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * TEMPLATE METHOD PATTERN
     * Method template yang bisa di-override oleh child classes
     */
    protected function getViewData()
    {
        return [
            'user' => auth()->user(),
            'appName' => config('app.name')
        ];
    }

    /**
     * COMMON METHOD - reusable across all controllers
     */
    protected function respondWithSuccess($message, $data = null)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    protected function respondWithError($message, $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }
}
```

#### **📋 Specialized Controllers - Inheritance in Action**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/DrugController.php` (lines 1-40)

```php
// app/Http/Controllers/DrugController.php
<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * INHERITANCE - DrugController extends base Controller
 * Mewarisi semua method dari parent class
 */
class DrugController extends Controller
{
    /**
     * OVERRIDE PARENT METHOD - demonstrasi POLYMORPHISM
     */
    protected function getViewData()
    {
        $baseData = parent::getViewData(); // Memanggil parent method

        return array_merge($baseData, [
            'categories' => Category::all(),
            'totalDrugs' => Drug::count()
        ]);
    }

    /**
     * ENCAPSULATION - business logic tersembunyi
     */
    public function index()
    {
        $drugs = Drug::with('category')
                    ->available() // Menggunakan scope dari Model
                    ->paginate(10);

        return view('drugs.index', array_merge(
            $this->getViewData(),
            compact('drugs')
        ));
    }

    /**
     * DEPENDENCY INJECTION - demonstrasi LOOSE COUPLING
     */
    public function store(Request $request)
    {
        $validated = $this->validateDrugData($request);

        $drug = Drug::create($validated);

        return $this->respondWithSuccess(
            'Drug created successfully',
            $drug
        );
    }

    /**
     * PRIVATE METHOD - demonstrasi ENCAPSULATION
     */
    private function validateDrugData(Request $request)
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:categories,id',
            'TanggalKadaluarsa' => 'nullable|date|after:today'
        ]);
    }
}
```

### **3. Polymorphism Implementation**

#### **🔄 Interface dan Polymorphic Behavior**

**📂 Bukti Implementasi:**

-   **File**: `app/Contracts/PaymentInterface.php` (lines 1-20)
-   **File**: `app/Services/CashPaymentService.php` (lines 1-30)

```php
// app/Contracts/PaymentInterface.php
<?php

namespace App\Contracts;

/**
 * INTERFACE - demonstrasi ABSTRACTION
 * Mendefinisikan contract untuk payment methods
 */
interface PaymentInterface
{
    public function processPayment($amount);
    public function validatePayment($data);
    public function getPaymentMethod();
}
```

```php
// app/Services/CashPaymentService.php
<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

/**
 * CONCRETE IMPLEMENTATION - demonstrasi POLYMORPHISM
 * Implementasi spesifik untuk cash payment
 */
class CashPaymentService implements PaymentInterface
{
    public function processPayment($amount)
    {
        // Cash payment logic
        return [
            'status' => 'success',
            'method' => 'cash',
            'amount' => $amount,
            'transaction_id' => 'CASH_' . time()
        ];
    }

    public function validatePayment($data)
    {
        return isset($data['amount']) && $data['amount'] > 0;
    }

    public function getPaymentMethod()
    {
        return 'Cash Payment';
    }
}
```

#### **🛒 Polymorphic Relationships dalam Models**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/Purchase.php` (lines 1-50)

```php
// app/Models/Purchase.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'payment_method'
    ];

    /**
     * POLYMORPHIC RELATIONSHIP
     * Satu purchase bisa memiliki banyak items (drugs)
     */
    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * RELATIONSHIP dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * POLYMORPHISM - Status-based behavior
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            default => '<span class="badge bg-secondary">Unknown</span>'
        };
    }

    /**
     * BUSINESS LOGIC - Method untuk mengubah status
     */
    public function complete()
    {
        $this->update(['status' => 'completed']);

        // Update stok untuk setiap item
        foreach ($this->items as $item) {
            $item->drug->reduceStock($item->quantity);
        }
    }
}
```

### **4. Abstraction Implementation**

#### **🏭 Service Layer - Business Logic Abstraction**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/PurchaseService.php` (lines 1-80)

```php
// app/Services/PurchaseService.php
<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\Drug;
use App\Contracts\PaymentInterface;
use Illuminate\Support\Facades\DB;

/**
 * SERVICE CLASS - demonstrasi ABSTRACTION
 * Menyembunyikan kompleksitas business logic
 */
class PurchaseService
{
    private PaymentInterface $paymentService;

    /**
     * DEPENDENCY INJECTION - loose coupling
     */
    public function __construct(PaymentInterface $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * HIGH-LEVEL METHOD - abstraksi proses pembelian
     */
    public function createPurchase($userId, $items, $paymentData)
    {
        return DB::transaction(function () use ($userId, $items, $paymentData) {
            // Validasi stok
            $this->validateStock($items);

            // Hitung total
            $totalAmount = $this->calculateTotal($items);

            // Process payment
            $paymentResult = $this->paymentService->processPayment($totalAmount);

            if ($paymentResult['status'] !== 'success') {
                throw new \Exception('Payment failed');
            }

            // Buat purchase
            $purchase = $this->createPurchaseRecord($userId, $totalAmount, $paymentResult);

            // Buat purchase items
            $this->createPurchaseItems($purchase, $items);

            return $purchase;
        });
    }

    /**
     * PRIVATE METHODS - ENCAPSULATION
     * Menyembunyikan detail implementasi
     */
    private function validateStock($items)
    {
        foreach ($items as $item) {
            $drug = Drug::find($item['drug_id']);
            if (!$drug || $drug->stok < $item['quantity']) {
                throw new \Exception("Insufficient stock for {$drug->nama}");
            }
        }
    }

    private function calculateTotal($items)
    {
        $total = 0;
        foreach ($items as $item) {
            $drug = Drug::find($item['drug_id']);
            $total += $drug->harga * $item['quantity'];
        }
        return $total;
    }

    private function createPurchaseRecord($userId, $totalAmount, $paymentResult)
    {
        return Purchase::create([
            'user_id' => $userId,
            'total_amount' => $totalAmount,
            'status' => 'completed',
            'payment_method' => $paymentResult['method'],
            'transaction_id' => $paymentResult['transaction_id']
        ]);
    }

    private function createPurchaseItems($purchase, $items)
    {
        foreach ($items as $item) {
            $drug = Drug::find($item['drug_id']);
            $purchase->items()->create([
                'drug_id' => $item['drug_id'],
                'quantity' => $item['quantity'],
                'price' => $drug->harga,
                'subtotal' => $drug->harga * $item['quantity']
            ]);
        }
    }
}
```

### **5. Design Patterns Implementation**

#### **🏗️ Factory Pattern - User Creation**

**📂 Bukti Implementasi:**

-   **File**: `app/Factories/UserFactory.php` (lines 1-40)

```php
// app/Factories/UserFactory.php
<?php

namespace App\Factories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * FACTORY PATTERN - demonstrasi CREATIONAL PATTERN
 * Abstraksi pembuatan object User
 */
class UserFactory
{
    /**
     * STATIC FACTORY METHOD
     */
    public static function createAdmin($data)
    {
        return self::createUser($data, 'admin');
    }

    public static function createPharmacist($data)
    {
        return self::createUser($data, 'pharmacist');
    }

    public static function createCustomer($data)
    {
        return self::createUser($data, 'customer');
    }

    /**
     * PRIVATE HELPER METHOD - ENCAPSULATION
     */
    private static function createUser($data, $role)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
            'avatar' => $data['avatar'] ?? null
        ]);
    }
}
```

#### **🔍 Observer Pattern - Model Events**

**📂 Bukti Implementasi:**

-   **File**: `app/Observers/DrugObserver.php` (lines 1-40)

```php
// app/Observers/DrugObserver.php
<?php

namespace App\Observers;

use App\Models\Drug;
use Illuminate\Support\Facades\Log;

/**
 * OBSERVER PATTERN - demonstrasi BEHAVIORAL PATTERN
 * Observing changes pada Drug model
 */
class DrugObserver
{
    /**
     * Handle the Drug "creating" event.
     */
    public function creating(Drug $drug)
    {
        Log::info("New drug is being created: {$drug->nama}");
    }

    /**
     * Handle the Drug "created" event.
     */
    public function created(Drug $drug)
    {
        Log::info("Drug created successfully: {$drug->nama} (ID: {$drug->id})");
    }

    /**
     * Handle the Drug "updating" event.
     */
    public function updating(Drug $drug)
    {
        if ($drug->isDirty('stok')) {
            $oldStock = $drug->getOriginal('stok');
            $newStock = $drug->stok;

            Log::info("Stock updated for {$drug->nama}: {$oldStock} → {$newStock}");
        }
    }

    /**
     * Handle the Drug "deleting" event.
     */
    public function deleting(Drug $drug)
    {
        if ($drug->stok > 0) {
            Log::warning("Deleting drug with remaining stock: {$drug->nama} (Stock: {$drug->stok})");
        }
    }
}
```

### **6. Middleware - Decorator Pattern**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Middleware/CheckRole.php` (lines 1-40)

```php
// app/Http/Middleware/CheckRole.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * DECORATOR PATTERN - menambahkan functionality ke request
 * STRATEGY PATTERN - berbeda strategy berdasarkan role
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     * Demonstrasi SINGLE RESPONSIBILITY PRINCIPLE
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // GUARD CLAUSE - early return pattern
        if (!auth()->check()) {
            return redirect('login')->with('error', 'Please login first');
        }

        $user = auth()->user();

        // POLYMORPHISM - different behavior based on role
        if (!$this->hasRequiredRole($user, $roles)) {
            abort(403, 'Access denied. Required roles: ' . implode(', ', $roles));
        }

        // DECORATOR - menambahkan informasi ke request
        $request->merge(['current_user_role' => $user->role]);

        return $next($request);
    }

    /**
     * PRIVATE METHOD - ENCAPSULATION
     */
    private function hasRequiredRole($user, $roles)
    {
        return in_array($user->role, $roles);
    }
}
```

## 📊 **OOP Principles Analysis**

### **1. Encapsulation Implementation:**

| Konsep                    | Implementasi dalam ApotekPro               | File Reference                            |
| ------------------------- | ------------------------------------------ | ----------------------------------------- |
| **Private Properties**    | `protected $fillable`, `protected $hidden` | `app/Models/*.php`                        |
| **Accessor Methods**      | `getFormattedPriceAttribute()`             | `app/Models/Drug.php`                     |
| **Data Validation**       | `validateDrugData()` private method        | `app/Http/Controllers/DrugController.php` |
| **Business Logic Hiding** | Service layer methods                      | `app/Services/PurchaseService.php`        |

### **2. Inheritance Hierarchy:**

```
Controller (Base)
├── DrugController
├── UserController
├── PurchaseController
└── ReportController

Model (Eloquent Base)
├── User
├── Drug
├── Category
├── Purchase
└── PurchaseItem

Middleware (Base)
├── CheckRole
├── CheckOwnership
└── LogActivity
```

### **3. Polymorphism Examples:**

| Type                         | Implementation                     | File Reference            |
| ---------------------------- | ---------------------------------- | ------------------------- |
| **Method Overriding**        | `getViewData()` dalam controllers  | `app/Http/Controllers/`   |
| **Interface Implementation** | `PaymentInterface` implementations | `app/Services/`           |
| **Role-based Behavior**      | User role methods                  | `app/Models/User.php`     |
| **Status-based Display**     | Purchase status badges             | `app/Models/Purchase.php` |

### **4. Abstraction Layers:**

```
Presentation Layer (Views)
       ↓
Controller Layer (HTTP Logic)
       ↓
Service Layer (Business Logic)
       ↓
Model Layer (Data Access)
       ↓
Database Layer (Storage)
```

## 🛠️ **Latihan Praktis**

### **1. Class Design Exercise**

Buat class baru dengan menerapkan prinsip OOP:

```php
// Buat class Report dengan inheritance dari BaseReport
// Implementasikan interface ReportInterface
// Gunakan traits untuk reusable functionality
```

### **2. Polymorphism Challenge**

Implementasikan payment method baru:

```php
// Buat DigitalPaymentService yang implements PaymentInterface
// Override behavior untuk digital payment specifics
// Test polymorphic behavior dengan different payment types
```

### **3. Design Pattern Implementation**

Implementasikan design pattern baru:

```php
// Singleton pattern untuk Configuration management
// Command pattern untuk order processing
// Strategy pattern untuk different shipping methods
```

---

**💡 Kesimpulan:** Implementasi OOP dalam ApotekPro mendemonstrasikan penguasaan komprehensif terhadap prinsip-prinsip pemrograman berorientasi objek, mulai dari konsep dasar hingga design patterns advanced, dengan fokus pada maintainability, scalability, dan code quality.

**🎯 Poin Pembelajaran Utama:**

-   **Encapsulation** melindungi data dan menyembunyikan kompleksitas internal
-   **Inheritance** memungkinkan code reuse dan hierarki yang logis
-   **Polymorphism** memberikan fleksibilitas dalam perilaku object
-   **Abstraction** menyederhanakan interface dan memisahkan concerns
-   **Design Patterns** menyediakan solusi proven untuk masalah umum dalam development

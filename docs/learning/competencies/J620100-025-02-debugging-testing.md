# J.620100.025.02 - Melakukan Debugging dan Testing

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk melakukan debugging aplikasi dan implementasi testing yang komprehensif. Meliputi penggunaan debugging tools, error handling, unit testing, integration testing, dan performance testing untuk memastikan kualitas dan reliability aplikasi.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan debugging tools dan techniques yang efektif
-   ✅ Menangani error dan exception handling dengan tepat
-   ✅ Membuat unit tests untuk validasi logic aplikasi
-   ✅ Mengimplementasikan integration tests untuk workflow validation
-   ✅ Melakukan performance testing dan optimization
-   ✅ Menggunakan logging system untuk monitoring dan troubleshooting

## 🔍 **Implementasi Debugging & Testing di ApotekPro**

### **1. Error Handling & Exception Management**

#### **🚨 Custom Exception Classes**

**📂 Bukti Implementasi:**

-   **File**: `app/Exceptions/InsufficientStockException.php`

```php
// app/Exceptions/InsufficientStockException.php
<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InsufficientStockException extends Exception
{
    private $drugName;
    private $availableStock;
    private $requestedQuantity;

    public function __construct($drugName, $availableStock, $requestedQuantity)
    {
        $this->drugName = $drugName;
        $this->availableStock = $availableStock;
        $this->requestedQuantity = $requestedQuantity;

        $message = "Stok tidak mencukupi untuk {$drugName}. Tersedia: {$availableStock}, Diminta: {$requestedQuantity}";

        parent::__construct($message);
    }

    /**
     * CUSTOM ERROR RESPONSE untuk API
     */
    public function render(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Insufficient Stock',
                'message' => $this->getMessage(),
                'details' => [
                    'drug_name' => $this->drugName,
                    'available_stock' => $this->availableStock,
                    'requested_quantity' => $this->requestedQuantity
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        return redirect()->back()
                        ->withErrors(['stock' => $this->getMessage()])
                        ->withInput();
    }

    /**
     * LOG context untuk debugging
     */
    public function context()
    {
        return [
            'drug_name' => $this->drugName,
            'available_stock' => $this->availableStock,
            'requested_quantity' => $this->requestedQuantity,
            'user_id' => auth()->id()
        ];
    }
}
```

#### **🔧 Global Exception Handler**

**📂 Bukti Implementasi:**

-   **File**: `app/Exceptions/Handler.php` (lines 20-80)

```php
// app/Exceptions/Handler.php
<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * EXCEPTION MAPPING untuk specific handling
     */
    protected $dontReport = [
        ValidationException::class,
    ];

    /**
     * REPORT method untuk logging
     */
    public function report(Throwable $exception)
    {
        // LOG critical errors dengan context
        if ($this->shouldReport($exception)) {
            Log::error('Application Error', [
                'exception' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'user_id' => auth()->id(),
                'request_url' => request()->fullUrl(),
                'request_data' => request()->all()
            ]);
        }

        parent::report($exception);
    }

    /**
     * RENDER method untuk custom error responses
     */
    public function render($request, Throwable $exception)
    {
        // CUSTOM handling untuk specific exceptions
        if ($exception instanceof ModelNotFoundException) {
            return $this->handleModelNotFound($request, $exception);
        }

        if ($exception instanceof InsufficientStockException) {
            return $exception->render($request);
        }

        // API ERROR RESPONSES
        if ($request->expectsJson()) {
            return $this->renderJsonError($request, $exception);
        }

        return parent::render($request, $exception);
    }

    /**
     * SPECIFIC ERROR HANDLERS
     */
    private function handleModelNotFound($request, $exception)
    {
        $model = strtolower(class_basename($exception->getModel()));

        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Resource Not Found',
                'message' => "The requested {$model} was not found."
            ], 404);
        }

        return redirect()->route('home')
                        ->with('error', "Data {$model} tidak ditemukan.");
    }

    private function renderJsonError($request, $exception)
    {
        $status = method_exists($exception, 'getStatusCode')
                ? $exception->getStatusCode()
                : 500;

        return response()->json([
            'error' => 'Server Error',
            'message' => config('app.debug') ? $exception->getMessage() : 'Something went wrong',
            'trace' => config('app.debug') ? $exception->getTrace() : null
        ], $status);
    }
}
```

### **2. Debugging Tools & Techniques**

#### **🔍 Debug Helper Implementation**

**📂 Bukti Implementasi:**

-   **File**: `app/Helpers/DebugHelper.php`

```php
// app/Helpers/DebugHelper.php
<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DebugHelper
{
    /**
     * QUERY DEBUGGING - Log SQL queries
     */
    public static function enableQueryLogging()
    {
        if (config('app.debug')) {
            DB::listen(function ($query) {
                Log::channel('debug')->info('SQL Query', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $query->time . 'ms',
                    'connection' => $query->connectionName
                ]);
            });
        }
    }

    /**
     * PERFORMANCE MONITORING
     */
    public static function measureExecutionTime($callback, $label = 'Operation')
    {
        $startTime = microtime(true);

        $result = $callback();

        $executionTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds

        Log::channel('performance')->info("Performance: {$label}", [
            'execution_time' => number_format($executionTime, 2) . 'ms',
            'memory_usage' => self::getMemoryUsage()
        ]);

        return $result;
    }

    /**
     * MEMORY USAGE TRACKING
     */
    public static function getMemoryUsage()
    {
        return [
            'current' => number_format(memory_get_usage(true) / 1024 / 1024, 2) . 'MB',
            'peak' => number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . 'MB'
        ];
    }

    /**
     * VARIABLE DUMPING dengan context
     */
    public static function dump($variable, $label = 'Debug', $context = [])
    {
        if (config('app.debug')) {
            Log::channel('debug')->info("Debug: {$label}", [
                'data' => $variable,
                'context' => $context,
                'backtrace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3)
            ]);
        }
    }
}
```

#### **📊 Request/Response Debugging Middleware**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Middleware/DebugMiddleware.php`

```php
// app/Http/Middleware/DebugMiddleware.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Helpers\DebugHelper;

class DebugMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // REQUEST LOGGING
        if (config('app.debug')) {
            Log::channel('requests')->info('Incoming Request', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'user_id' => auth()->id(),
                'headers' => $request->headers->all(),
                'input' => $request->except(['password', 'password_confirmation'])
            ]);
        }

        // EXECUTION TIME MEASUREMENT
        $startTime = microtime(true);

        $response = $next($request);

        $executionTime = (microtime(true) - $startTime) * 1000;

        // RESPONSE LOGGING
        if (config('app.debug')) {
            Log::channel('requests')->info('Outgoing Response', [
                'status_code' => $response->getStatusCode(),
                'execution_time' => number_format($executionTime, 2) . 'ms',
                'memory_usage' => DebugHelper::getMemoryUsage(),
                'response_size' => strlen($response->getContent()) . ' bytes'
            ]);
        }

        return $response;
    }
}
```

### **3. Unit Testing Implementation**

#### **🧪 Model Testing**

**📂 Bukti Implementasi:**

-   **File**: `tests/Unit/DrugTest.php`

```php
// tests/Unit/DrugTest.php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Drug;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DrugTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // SETUP test data
        $this->category = Category::factory()->create([
            'nama' => 'Test Category'
        ]);
    }

    /**
     * TEST basic drug creation
     */
    public function test_drug_can_be_created()
    {
        $drugData = [
            'nama' => 'Test Drug',
            'deskripsi' => 'Test Description',
            'harga' => 10000.00,
            'stok' => 50,
            'kategori_id' => $this->category->id,
            'TanggalKadaluarsa' => now()->addMonths(12)
        ];

        $drug = Drug::create($drugData);

        $this->assertDatabaseHas('drugs', [
            'nama' => 'Test Drug',
            'harga' => 10000.00
        ]);

        $this->assertEquals('Test Drug', $drug->nama);
        $this->assertEquals(50, $drug->stok);
    }

    /**
     * TEST business logic methods
     */
    public function test_drug_availability_check()
    {
        $availableDrug = Drug::factory()->create(['stok' => 10]);
        $outOfStockDrug = Drug::factory()->create(['stok' => 0]);

        $this->assertTrue($availableDrug->isAvailable());
        $this->assertFalse($outOfStockDrug->isAvailable());
    }

    /**
     * TEST expiration logic
     */
    public function test_drug_expiration_check()
    {
        $expiredDrug = Drug::factory()->create([
            'TanggalKadaluarsa' => now()->subDays(1)
        ]);

        $validDrug = Drug::factory()->create([
            'TanggalKadaluarsa' => now()->addDays(30)
        ]);

        $this->assertTrue($expiredDrug->isExpired());
        $this->assertFalse($validDrug->isExpired());
    }

    /**
     * TEST relationships
     */
    public function test_drug_belongs_to_category()
    {
        $drug = Drug::factory()->create([
            'kategori_id' => $this->category->id
        ]);

        $this->assertInstanceOf(Category::class, $drug->category);
        $this->assertEquals($this->category->id, $drug->category->id);
    }

    /**
     * TEST scopes
     */
    public function test_available_scope()
    {
        Drug::factory()->create(['stok' => 10]); // Available
        Drug::factory()->create(['stok' => 0]);  // Not available

        $availableDrugs = Drug::available()->get();

        $this->assertCount(1, $availableDrugs);
        $this->assertTrue($availableDrugs->first()->stok > 0);
    }

    /**
     * TEST stock reduction
     */
    public function test_stock_reduction()
    {
        $drug = Drug::factory()->create(['stok' => 10]);

        $result = $drug->reduceStock(5);

        $this->assertTrue($result);
        $this->assertEquals(5, $drug->fresh()->stok);
    }

    public function test_insufficient_stock_reduction()
    {
        $drug = Drug::factory()->create(['stok' => 3]);

        $result = $drug->reduceStock(5);

        $this->assertFalse($result);
        $this->assertEquals(3, $drug->fresh()->stok);
    }
}
```

#### **🔧 Service Testing**

**📂 Bukti Implementasi:**

-   **File**: `tests/Unit/PurchaseServiceTest.php`

```php
// tests/Unit/PurchaseServiceTest.php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\PurchaseService;
use App\Services\CashPaymentService;
use App\Models\User;
use App\Models\Drug;
use App\Models\Purchase;
use App\Exceptions\InsufficientStockException;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PurchaseServiceTest extends TestCase
{
    use RefreshDatabase;

    private PurchaseService $purchaseService;
    private User $user;
    private Drug $drug;

    protected function setUp(): void
    {
        parent::setUp();

        $this->purchaseService = new PurchaseService(
            new CashPaymentService()
        );

        $this->user = User::factory()->create();
        $this->drug = Drug::factory()->create([
            'harga' => 10000,
            'stok' => 20
        ]);
    }

    /**
     * TEST successful purchase creation
     */
    public function test_successful_purchase_creation()
    {
        $items = [
            [
                'drug_id' => $this->drug->id,
                'quantity' => 2
            ]
        ];

        $paymentData = [
            'method' => 'cash',
            'amount' => 20000
        ];

        $purchase = $this->purchaseService->createPurchase(
            $this->user->id,
            $items,
            $paymentData
        );

        // ASSERT purchase created
        $this->assertInstanceOf(Purchase::class, $purchase);
        $this->assertEquals('completed', $purchase->status);
        $this->assertEquals(20000, $purchase->total_amount);

        // ASSERT stock updated
        $this->assertEquals(18, $this->drug->fresh()->stok);

        // ASSERT purchase items created
        $this->assertCount(1, $purchase->items);
    }

    /**
     * TEST insufficient stock exception
     */
    public function test_insufficient_stock_throws_exception()
    {
        $items = [
            [
                'drug_id' => $this->drug->id,
                'quantity' => 25 // More than available stock (20)
            ]
        ];

        $this->expectException(InsufficientStockException::class);

        $this->purchaseService->createPurchase(
            $this->user->id,
            $items,
            ['method' => 'cash']
        );

        // ASSERT stock unchanged
        $this->assertEquals(20, $this->drug->fresh()->stok);
    }

    /**
     * TEST transaction rollback on failure
     */
    public function test_transaction_rollback_on_payment_failure()
    {
        // MOCK payment service to fail
        $failingPaymentService = $this->createMock(CashPaymentService::class);
        $failingPaymentService->method('processPayment')
                             ->willReturn(['status' => 'failed']);

        $purchaseService = new PurchaseService($failingPaymentService);

        $items = [
            [
                'drug_id' => $this->drug->id,
                'quantity' => 2
            ]
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Payment failed');

        $purchaseService->createPurchase(
            $this->user->id,
            $items,
            ['method' => 'cash']
        );

        // ASSERT no purchase created
        $this->assertEquals(0, Purchase::count());

        // ASSERT stock unchanged
        $this->assertEquals(20, $this->drug->fresh()->stok);
    }
}
```

### **4. Feature Testing**

#### **🌐 HTTP Feature Tests**

**📂 Bukti Implementasi:**

-   **File**: `tests/Feature/DrugManagementTest.php`

```php
// tests/Feature/DrugManagementTest.php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Drug;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DrugManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->customer = User::factory()->create(['role' => 'customer']);
        $this->category = Category::factory()->create();
    }

    /**
     * TEST admin can view drugs list
     */
    public function test_admin_can_view_drugs_list()
    {
        Drug::factory()->count(5)->create([
            'kategori_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
                         ->get('/admin/drugs');

        $response->assertStatus(200);
        $response->assertViewIs('admin.drugs.index');
        $response->assertViewHas('drugs');
    }

    /**
     * TEST admin can create new drug
     */
    public function test_admin_can_create_drug()
    {
        $drugData = [
            'nama' => 'New Drug',
            'deskripsi' => 'Drug description',
            'harga' => 15000,
            'stok' => 30,
            'kategori_id' => $this->category->id,
            'TanggalKadaluarsa' => now()->addYear()->format('Y-m-d')
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/drugs', $drugData);

        $response->assertRedirect();
        $this->assertDatabaseHas('drugs', [
            'nama' => 'New Drug',
            'harga' => 15000
        ]);
    }

    /**
     * TEST validation errors
     */
    public function test_drug_creation_requires_valid_data()
    {
        $invalidData = [
            'nama' => '', // Required field empty
            'harga' => -100, // Negative price
            'stok' => 'invalid', // Non-numeric stock
        ];

        $response = $this->actingAs($this->admin)
                         ->post('/admin/drugs', $invalidData);

        $response->assertSessionHasErrors(['nama', 'harga', 'stok']);
        $this->assertEquals(0, Drug::count());
    }

    /**
     * TEST authorization
     */
    public function test_customer_cannot_access_drug_management()
    {
        $response = $this->actingAs($this->customer)
                         ->get('/admin/drugs');

        $response->assertStatus(403);
    }

    /**
     * TEST API endpoints
     */
    public function test_api_returns_drugs_json()
    {
        $drugs = Drug::factory()->count(3)->create([
            'kategori_id' => $this->category->id
        ]);

        $response = $this->actingAs($this->admin)
                         ->getJson('/api/drugs');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'nama', 'harga', 'stok', 'category']
            ]
        ]);
    }
}
```

### **5. Database Testing**

**📂 Bukti Implementasi:**

-   **File**: `tests/Feature/DatabaseTest.php`

```php
// tests/Feature/DatabaseTest.php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Drug;
use App\Models\User;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TEST database transactions
     */
    public function test_purchase_transaction_integrity()
    {
        $user = User::factory()->create();
        $drug = Drug::factory()->create(['stok' => 10]);

        DB::transaction(function () use ($user, $drug) {
            $purchase = Purchase::create([
                'user_id' => $user->id,
                'total_amount' => 20000,
                'status' => 'completed'
            ]);

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'drug_id' => $drug->id,
                'quantity' => 2,
                'price' => 10000,
                'subtotal' => 20000
            ]);

            $drug->decrement('stok', 2);
        });

        // ASSERT all changes committed
        $this->assertEquals(8, $drug->fresh()->stok);
        $this->assertEquals(1, Purchase::count());
        $this->assertEquals(1, PurchaseItem::count());
    }

    /**
     * TEST foreign key constraints
     */
    public function test_foreign_key_constraints()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        // Try to create purchase item with non-existent drug
        PurchaseItem::create([
            'purchase_id' => 1,
            'drug_id' => 999, // Non-existent
            'quantity' => 1,
            'price' => 10000,
            'subtotal' => 10000
        ]);
    }

    /**
     * TEST query performance
     */
    public function test_query_performance()
    {
        // Create test data
        $drugs = Drug::factory()->count(100)->create();

        // MEASURE query performance
        $startTime = microtime(true);

        $result = Drug::with('category')
                     ->available()
                     ->paginate(10);

        $queryTime = (microtime(true) - $startTime) * 1000;

        // ASSERT reasonable query time (under 100ms)
        $this->assertLessThan(100, $queryTime);
        $this->assertCount(10, $result);
    }
}
```

### **6. Logging & Monitoring**

#### **📝 Custom Logging Channels**

**📂 Bukti Implementasi:**

-   **File**: `config/logging.php` (custom channels)

```php
// config/logging.php - Custom channels
'channels' => [
    // ... existing channels

    'debug' => [
        'driver' => 'daily',
        'path' => storage_path('logs/debug.log'),
        'level' => 'debug',
        'days' => 7,
    ],

    'performance' => [
        'driver' => 'daily',
        'path' => storage_path('logs/performance.log'),
        'level' => 'info',
        'days' => 30,
    ],

    'requests' => [
        'driver' => 'daily',
        'path' => storage_path('logs/requests.log'),
        'level' => 'info',
        'days' => 14,
    ],

    'business' => [
        'driver' => 'daily',
        'path' => storage_path('logs/business.log'),
        'level' => 'info',
        'days' => 90,
    ],
],
```

#### **📊 Business Logic Logging**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/PurchaseService.php` (logging implementation)

```php
// Enhanced logging in PurchaseService
use Illuminate\Support\Facades\Log;

public function createPurchase($userId, $items, $paymentData)
{
    // LOG purchase attempt
    Log::channel('business')->info('Purchase attempt started', [
        'user_id' => $userId,
        'items_count' => count($items),
        'payment_method' => $paymentData['method'] ?? 'unknown'
    ]);

    try {
        $purchase = DB::transaction(function () use ($userId, $items, $paymentData) {
            // ... transaction logic

            // LOG successful steps
            Log::channel('business')->info('Purchase created successfully', [
                'purchase_id' => $purchase->id,
                'user_id' => $userId,
                'total_amount' => $purchase->total_amount,
                'items_count' => count($items)
            ]);

            return $purchase;
        });

        return $purchase;

    } catch (\Exception $e) {
        // LOG detailed error information
        Log::channel('business')->error('Purchase creation failed', [
            'user_id' => $userId,
            'error_message' => $e->getMessage(),
            'error_file' => $e->getFile(),
            'error_line' => $e->getLine(),
            'items' => $items,
            'payment_data' => $paymentData
        ]);

        throw $e;
    }
}
```

## 🛠️ **Latihan Praktis**

### **1. Error Handling Challenge**

Implementasikan comprehensive error handling:

```php
// Buat custom exceptions untuk:
// - ExpiredDrugException
// - InvalidPaymentException
// - DatabaseConnectionException
// - RateLimitException
```

### **2. Testing Coverage**

Tingkatkan test coverage untuk:

```php
// - Edge cases testing
// - Boundary value testing
// - Negative scenario testing
// - Performance benchmarking
```

### **3. Monitoring Dashboard**

Implementasikan real-time monitoring:

```php
// - Error rate tracking
// - Response time monitoring
// - Database query analysis
// - User activity logging
```

---

**💡 Kesimpulan:** Implementasi debugging dan testing di ApotekPro mendemonstrasikan penggunaan comprehensive error handling, systematic testing approaches, performance monitoring, dan logging strategies yang efektif untuk memastikan aplikasi yang reliable dan maintainable.

**🎯 Poin Pembelajaran Utama:**

-   **Error Handling** yang proactive mencegah application crashes
-   **Unit Testing** memvalidasi individual components secara isolated
-   **Feature Testing** memastikan end-to-end functionality works correctly
-   **Performance Testing** mengidentifikasi bottlenecks sebelum production
-   **Logging Strategy** memberikan visibility untuk troubleshooting dan monitoring

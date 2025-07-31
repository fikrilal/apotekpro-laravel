# J.620100.017.02 - Mengimplementasikan Pemrograman Terstruktur

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk mengimplementasikan prinsip-prinsip pemrograman terstruktur dalam pengembangan aplikasi. Meliputi penerapan control structures, modular programming, separation of concerns, dan clean code practices untuk menciptakan kode yang readable, maintainable, dan scalable.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan control structures (sequence, selection, iteration) dengan tepat
-   ✅ Menerapkan modular programming dan function decomposition
-   ✅ Menggunakan separation of concerns dalam arsitektur kode
-   ✅ Mengimplementasikan error handling dan validation yang terstruktur
-   ✅ Menerapkan clean code principles dan coding standards
-   ✅ Menggunakan design patterns untuk struktur kode yang konsisten

## 🏗️ **Implementasi Structured Programming di ApotekPro**

### **1. Control Structures Implementation**

#### **🔀 Sequence Control - Linear Execution**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/PurchaseController.php`

```php
// app/Http/Controllers/PurchaseController.php
<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Drug;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    /**
     * SEQUENCE CONTROL - Step-by-step process
     * Proses pembelian mengikuti urutan yang jelas dan terstruktur
     */
    public function store(Request $request)
    {
        // STEP 1: Input validation
        $validatedData = $this->validatePurchaseData($request);

        // STEP 2: User authentication check
        $user = $this->getCurrentUser();

        // STEP 3: Calculate total amount
        $totalAmount = $this->calculateTotalAmount($validatedData['items']);

        // STEP 4: Check stock availability
        $this->verifyStockAvailability($validatedData['items']);

        // STEP 5: Create purchase record
        $purchase = $this->createPurchaseRecord($user, $totalAmount);

        // STEP 6: Create purchase items
        $this->createPurchaseItems($purchase, $validatedData['items']);

        // STEP 7: Update stock
        $this->updateDrugStock($validatedData['items']);

        // STEP 8: Generate response
        return $this->generateSuccessResponse($purchase);
    }

    /**
     * SEQUENTIAL validation process
     */
    private function validatePurchaseData(Request $request)
    {
        return $request->validate([
            'items' => 'required|array|min:1',
            'items.*.drug_id' => 'required|integer|exists:drugs,id',
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'payment_method' => 'required|string|in:cash,card,transfer'
        ]);
    }

    /**
     * SEQUENTIAL calculation process
     */
    private function calculateTotalAmount(array $items)
    {
        $total = 0;

        foreach ($items as $item) {
            $drug = Drug::find($item['drug_id']);
            $subtotal = $drug->harga * $item['quantity'];
            $total += $subtotal;
        }

        return $total;
    }
}
```

#### **🎯 Selection Control - Conditional Logic**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/PaymentService.php`

```php
// app/Services/PaymentService.php
<?php

namespace App\Services;

class PaymentService
{
    /**
     * SELECTION CONTROL - Multiple payment methods
     * Menggunakan control structures untuk handle different scenarios
     */
    public function processPayment($amount, $method, $paymentData = [])
    {
        // IF-ELSE STRUCTURE untuk payment method selection
        if ($method === 'cash') {
            return $this->processCashPayment($amount, $paymentData);
        } elseif ($method === 'card') {
            return $this->processCardPayment($amount, $paymentData);
        } elseif ($method === 'transfer') {
            return $this->processBankTransfer($amount, $paymentData);
        } else {
            throw new \InvalidArgumentException("Unsupported payment method: {$method}");
        }
    }

    /**
     * NESTED SELECTION - Complex business logic
     */
    private function processCashPayment($amount, $paymentData)
    {
        $cashReceived = $paymentData['cash_received'] ?? 0;

        // NESTED IF untuk cash validation
        if ($cashReceived < $amount) {
            return [
                'status' => 'failed',
                'message' => 'Insufficient cash amount',
                'required' => $amount,
                'received' => $cashReceived
            ];
        }

        $change = $cashReceived - $amount;

        // CONDITIONAL return based on change amount
        if ($change > 0) {
            return [
                'status' => 'success',
                'method' => 'cash',
                'amount' => $amount,
                'cash_received' => $cashReceived,
                'change' => $change,
                'transaction_id' => $this->generateTransactionId('CASH')
            ];
        } else {
            return [
                'status' => 'success',
                'method' => 'cash',
                'amount' => $amount,
                'transaction_id' => $this->generateTransactionId('CASH')
            ];
        }
    }

    /**
     * SWITCH-CASE alternative untuk cleaner selection
     */
    public function getPaymentFee($method, $amount)
    {
        return match($method) {
            'cash' => 0,
            'card' => $amount * 0.025, // 2.5% card fee
            'transfer' => 5000, // Flat transfer fee
            'ewallet' => $amount * 0.01, // 1% ewallet fee
            default => throw new \InvalidArgumentException("Unknown payment method: {$method}")
        };
    }
}
```

#### **🔄 Iteration Control - Loops and Repetition**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/InventoryService.php`

```php
// app/Services/InventoryService.php
<?php

namespace App\Services;

use App\Models\Drug;
use Carbon\Carbon;

class InventoryService
{
    /**
     * FOR LOOP - Processing collections
     */
    public function checkExpiringDrugs($daysAhead = 30)
    {
        $expiringDrugs = [];
        $cutoffDate = Carbon::now()->addDays($daysAhead);

        $drugs = Drug::whereNotNull('TanggalKadaluarsa')
                     ->where('TanggalKadaluarsa', '<=', $cutoffDate)
                     ->get();

        // FOREACH LOOP untuk process each drug
        foreach ($drugs as $drug) {
            $daysUntilExpiry = Carbon::now()->diffInDays($drug->TanggalKadaluarsa, false);

            $expiringDrugs[] = [
                'drug_id' => $drug->id,
                'nama' => $drug->nama,
                'stock' => $drug->stok,
                'expiry_date' => $drug->TanggalKadaluarsa,
                'days_until_expiry' => $daysUntilExpiry,
                'urgency_level' => $this->calculateUrgencyLevel($daysUntilExpiry)
            ];
        }

        return $expiringDrugs;
    }

    /**
     * WHILE LOOP - Process until condition met
     */
    public function processLowStockAlerts()
    {
        $processed = 0;
        $batchSize = 50;
        $offset = 0;

        // WHILE LOOP untuk batch processing
        while (true) {
            $lowStockDrugs = Drug::where('stok', '<=', 10)
                                 ->skip($offset)
                                 ->take($batchSize)
                                 ->get();

            // BREAK condition
            if ($lowStockDrugs->isEmpty()) {
                break;
            }

            // Process each batch
            foreach ($lowStockDrugs as $drug) {
                $this->sendLowStockAlert($drug);
                $processed++;
            }

            $offset += $batchSize;

            // SAFETY break untuk prevent infinite loop
            if ($processed > 1000) {
                \Log::warning('Low stock alert processing stopped at 1000 items');
                break;
            }
        }

        return $processed;
    }

    /**
     * DO-WHILE alternative menggunakan DO/UNTIL pattern
     */
    public function generateUniqueCode($prefix = 'DRG')
    {
        $attempts = 0;
        $maxAttempts = 100;

        do {
            $code = $prefix . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $exists = Drug::where('kode', $code)->exists();
            $attempts++;

            // GUARD clause untuk prevent infinite loop
            if ($attempts >= $maxAttempts) {
                throw new \Exception('Unable to generate unique code after ' . $maxAttempts . ' attempts');
            }

        } while ($exists);

        return $code;
    }
}
```

### **2. Modular Programming & Function Decomposition**

#### **🧩 Function Decomposition**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/DrugController.php`

```php
// app/Http/Controllers/DrugController.php
<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Category;
use Illuminate\Http\Request;

class DrugController extends Controller
{
    /**
     * MAIN FUNCTION - Orchestrates smaller functions
     */
    public function store(Request $request)
    {
        // FUNCTION DECOMPOSITION - Break complex process into smaller functions
        $validatedData = $this->validateDrugInput($request);
        $processedData = $this->preprocessDrugData($validatedData);
        $drug = $this->createDrugRecord($processedData);
        $this->handleDrugImage($drug, $request);
        $this->logDrugCreation($drug);

        return $this->formatSuccessResponse($drug);
    }

    /**
     * SINGLE RESPONSIBILITY - Input validation only
     */
    private function validateDrugInput(Request $request)
    {
        return $request->validate([
            'nama' => 'required|string|min:3|max:255|unique:drugs,nama',
            'deskripsi' => 'required|string|min:10|max:1000',
            'harga' => 'required|numeric|min:0|max:999999.99',
            'stok' => 'required|integer|min:0|max:99999',
            'kategori_id' => 'required|exists:categories,id',
            'TanggalKadaluarsa' => 'nullable|date|after:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
    }

    /**
     * SINGLE RESPONSIBILITY - Data preprocessing only
     */
    private function preprocessDrugData(array $data)
    {
        return [
            'nama' => ucwords(strtolower(trim($data['nama']))),
            'deskripsi' => trim($data['deskripsi']),
            'harga' => round($data['harga'], 2),
            'stok' => (int) $data['stok'],
            'kategori_id' => $data['kategori_id'],
            'TanggalKadaluarsa' => $data['TanggalKadaluarsa'] ?? null,
            'kode' => $this->generateDrugCode(),
            'created_by' => auth()->id()
        ];
    }

    /**
     * SINGLE RESPONSIBILITY - Record creation only
     */
    private function createDrugRecord(array $data)
    {
        return Drug::create($data);
    }

    /**
     * SINGLE RESPONSIBILITY - Image handling only
     */
    private function handleDrugImage(Drug $drug, Request $request)
    {
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('drugs', 'public');
            $drug->update(['image_path' => $imagePath]);
        }
    }

    /**
     * SINGLE RESPONSIBILITY - Logging only
     */
    private function logDrugCreation(Drug $drug)
    {
        \Log::info('New drug created', [
            'drug_id' => $drug->id,
            'nama' => $drug->nama,
            'created_by' => $drug->created_by,
            'timestamp' => now()
        ]);
    }

    /**
     * HELPER FUNCTION - Reusable code generation
     */
    private function generateDrugCode()
    {
        do {
            $code = 'DRG' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (Drug::where('kode', $code)->exists());

        return $code;
    }
}
```

#### **📦 Service Layer Modularization**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/ReportGeneratorService.php`

```php
// app/Services/ReportGeneratorService.php
<?php

namespace App\Services;

use Carbon\Carbon;

class ReportGeneratorService
{
    /**
     * MODULAR DESIGN - Separate concerns
     */
    public function generateSalesReport($startDate, $endDate, $format = 'array')
    {
        // MODULE 1: Data collection
        $salesData = $this->collectSalesData($startDate, $endDate);

        // MODULE 2: Data processing
        $processedData = $this->processSalesData($salesData);

        // MODULE 3: Data formatting
        $formattedData = $this->formatReportData($processedData, $format);

        // MODULE 4: Metadata addition
        $report = $this->addReportMetadata($formattedData, $startDate, $endDate);

        return $report;
    }

    /**
     * MODULE 1 - Data Collection
     */
    private function collectSalesData($startDate, $endDate)
    {
        return \DB::table('purchases')
            ->join('purchase_items', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->join('drugs', 'purchase_items.drug_id', '=', 'drugs.id')
            ->join('categories', 'drugs.kategori_id', '=', 'categories.id')
            ->select([
                'drugs.nama as drug_name',
                'categories.nama as category_name',
                'purchase_items.quantity',
                'purchase_items.price',
                'purchase_items.subtotal',
                'purchases.created_at'
            ])
            ->whereBetween('purchases.created_at', [$startDate, $endDate])
            ->where('purchases.status', 'completed')
            ->get();
    }

    /**
     * MODULE 2 - Data Processing
     */
    private function processSalesData($salesData)
    {
        $processed = [
            'total_revenue' => 0,
            'total_items_sold' => 0,
            'categories' => [],
            'top_drugs' => [],
            'daily_sales' => []
        ];

        foreach ($salesData as $sale) {
            // Aggregate totals
            $processed['total_revenue'] += $sale->subtotal;
            $processed['total_items_sold'] += $sale->quantity;

            // Category breakdown
            $this->aggregateCategoryData($processed['categories'], $sale);

            // Top drugs tracking
            $this->aggregateDrugData($processed['top_drugs'], $sale);

            // Daily sales tracking
            $this->aggregateDailyData($processed['daily_sales'], $sale);
        }

        return $this->finalizeProcessedData($processed);
    }

    /**
     * HELPER MODULE - Category aggregation
     */
    private function aggregateCategoryData(&$categories, $sale)
    {
        $categoryName = $sale->category_name;

        if (!isset($categories[$categoryName])) {
            $categories[$categoryName] = [
                'revenue' => 0,
                'quantity' => 0,
                'items_count' => 0
            ];
        }

        $categories[$categoryName]['revenue'] += $sale->subtotal;
        $categories[$categoryName]['quantity'] += $sale->quantity;
        $categories[$categoryName]['items_count']++;
    }

    /**
     * HELPER MODULE - Drug aggregation
     */
    private function aggregateDrugData(&$topDrugs, $sale)
    {
        $drugName = $sale->drug_name;

        if (!isset($topDrugs[$drugName])) {
            $topDrugs[$drugName] = [
                'revenue' => 0,
                'quantity' => 0,
                'avg_price' => 0
            ];
        }

        $topDrugs[$drugName]['revenue'] += $sale->subtotal;
        $topDrugs[$drugName]['quantity'] += $sale->quantity;
        $topDrugs[$drugName]['avg_price'] = $topDrugs[$drugName]['revenue'] / $topDrugs[$drugName]['quantity'];
    }

    /**
     * MODULE 3 - Data Formatting
     */
    private function formatReportData($data, $format)
    {
        switch ($format) {
            case 'json':
                return json_encode($data, JSON_PRETTY_PRINT);
            case 'csv':
                return $this->convertToCSV($data);
            case 'html':
                return $this->convertToHTML($data);
            default:
                return $data;
        }
    }
}
```

### **3. Separation of Concerns**

#### **🏛️ MVC Architecture Implementation**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/CustomerController.php` (Controller Layer)

```php
// app/Http/Controllers/CustomerController.php - CONTROLLER LAYER
<?php

namespace App\Http\Controllers;

use App\Services\CustomerService;
use App\Http\Requests\StoreCustomerRequest;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        // DEPENDENCY INJECTION untuk loose coupling
        $this->customerService = $customerService;
    }

    /**
     * CONTROLLER RESPONSIBILITY - HTTP request/response handling only
     */
    public function index(Request $request)
    {
        // CONTROLLER hanya handle HTTP logic
        $filters = $request->only(['search', 'status', 'sort']);

        // DELEGATE business logic ke service
        $customers = $this->customerService->getCustomersList($filters);

        // RETURN view dengan data
        return view('admin.customers.index', compact('customers', 'filters'));
    }

    /**
     * CONTROLLER hanya handle request validation dan response
     */
    public function store(StoreCustomerRequest $request)
    {
        try {
            // DELEGATE ke service layer
            $customer = $this->customerService->createCustomer($request->validated());

            return redirect()
                ->route('admin.customers.index')
                ->with('success', 'Customer created successfully');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }
}
```

**📂 Bukti Implementasi:**

-   **File**: `app/Services/CustomerService.php` (Service Layer)

```php
// app/Services/CustomerService.php - SERVICE LAYER
<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\CustomerRepository;
use Illuminate\Support\Facades\Hash;

class CustomerService
{
    private CustomerRepository $customerRepository;

    public function __construct(CustomerRepository $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    /**
     * SERVICE RESPONSIBILITY - Business logic only
     */
    public function createCustomer(array $data)
    {
        // BUSINESS LOGIC validation
        $this->validateBusinessRules($data);

        // PROCESS business data
        $processedData = $this->processCustomerData($data);

        // DELEGATE to repository
        $customer = $this->customerRepository->create($processedData);

        // BUSINESS LOGIC actions
        $this->sendWelcomeEmail($customer);
        $this->logCustomerCreation($customer);

        return $customer;
    }

    /**
     * BUSINESS RULES validation
     */
    private function validateBusinessRules(array $data)
    {
        // Age validation
        if (isset($data['birth_date'])) {
            $age = \Carbon\Carbon::parse($data['birth_date'])->age;
            if ($age < 18) {
                throw new \Exception('Customer must be at least 18 years old');
            }
        }

        // Email domain validation
        if (isset($data['email'])) {
            $bannedDomains = ['tempmail.com', '10minutemail.com'];
            $emailDomain = substr(strrchr($data['email'], "@"), 1);

            if (in_array($emailDomain, $bannedDomains)) {
                throw new \Exception('Email domain not allowed');
            }
        }
    }

    /**
     * DATA PROCESSING logic
     */
    private function processCustomerData(array $data)
    {
        return [
            'name' => ucwords(strtolower($data['name'])),
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'phone' => $this->formatPhoneNumber($data['phone'] ?? null),
            'birth_date' => $data['birth_date'] ?? null,
            'email_verified_at' => now(), // Auto-verify for admin created accounts
        ];
    }
}
```

**📂 Bukti Implementasi:**

-   **File**: `app/Repositories/CustomerRepository.php` (Repository Layer)

```php
// app/Repositories/CustomerRepository.php - REPOSITORY LAYER
<?php

namespace App\Repositories;

use App\Models\User;

class CustomerRepository
{
    /**
     * REPOSITORY RESPONSIBILITY - Data access only
     */
    public function create(array $data)
    {
        return User::create($data);
    }

    public function findById($id)
    {
        return User::where('role', 'customer')->findOrFail($id);
    }

    public function getWithFilters(array $filters = [])
    {
        $query = User::where('role', 'customer');

        // SEARCH filter
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // STATUS filter
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'verified') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        // SORTING
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'name':
                    $query->orderBy('name');
                    break;
                case 'recent':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('id', 'desc');
            }
        }

        return $query->paginate(15);
    }

    public function updateProfile($id, array $data)
    {
        $customer = $this->findById($id);
        $customer->update($data);
        return $customer;
    }

    public function delete($id)
    {
        $customer = $this->findById($id);
        return $customer->delete();
    }
}
```

### **4. Error Handling Structure**

#### **🚨 Structured Exception Handling**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/OrderProcessingService.php`

```php
// app/Services/OrderProcessingService.php
<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\PaymentFailedException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderProcessingService
{
    /**
     * STRUCTURED ERROR HANDLING dengan try-catch blocks
     */
    public function processOrder(array $orderData)
    {
        // OUTER TRY-CATCH untuk general error handling
        try {
            return DB::transaction(function () use ($orderData) {

                // STEP 1: Validate order with specific exception handling
                try {
                    $this->validateOrder($orderData);
                } catch (\InvalidArgumentException $e) {
                    throw new \Exception("Order validation failed: " . $e->getMessage());
                }

                // STEP 2: Check inventory with custom exception
                try {
                    $this->checkInventory($orderData['items']);
                } catch (InsufficientStockException $e) {
                    // SPECIFIC handling untuk stock issues
                    Log::warning('Stock insufficient for order', [
                        'order_data' => $orderData,
                        'error' => $e->getMessage()
                    ]);
                    throw $e; // Re-throw to outer catch
                }

                // STEP 3: Process payment with payment-specific handling
                try {
                    $paymentResult = $this->processPayment($orderData['payment']);
                } catch (PaymentFailedException $e) {
                    // SPECIFIC handling untuk payment issues
                    Log::error('Payment processing failed', [
                        'order_data' => $orderData,
                        'payment_error' => $e->getMessage()
                    ]);
                    throw new \Exception("Payment failed: " . $e->getMessage());
                }

                // STEP 4: Create order record
                $order = $this->createOrderRecord($orderData, $paymentResult);

                // STEP 5: Update inventory
                $this->updateInventory($orderData['items']);

                return $order;
            });

        } catch (InsufficientStockException $e) {
            // SPECIFIC RECOVERY untuk stock issues
            return $this->handleStockIssue($e, $orderData);

        } catch (PaymentFailedException $e) {
            // SPECIFIC RECOVERY untuk payment issues
            return $this->handlePaymentFailure($e, $orderData);

        } catch (\Exception $e) {
            // GENERAL ERROR HANDLING
            Log::error('Order processing failed', [
                'order_data' => $orderData,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception("Order processing failed: " . $e->getMessage());
        }
    }

    /**
     * VALIDATION with structured error reporting
     */
    private function validateOrder(array $orderData)
    {
        $errors = [];

        // COLLECT all validation errors
        if (empty($orderData['customer_id'])) {
            $errors[] = 'Customer ID is required';
        }

        if (empty($orderData['items']) || !is_array($orderData['items'])) {
            $errors[] = 'Order items are required';
        }

        if (empty($orderData['payment']['method'])) {
            $errors[] = 'Payment method is required';
        }

        // THROW structured exception dengan all errors
        if (!empty($errors)) {
            throw new \InvalidArgumentException('Validation errors: ' . implode(', ', $errors));
        }
    }

    /**
     * STRUCTURED RECOVERY methods
     */
    private function handleStockIssue(InsufficientStockException $e, array $orderData)
    {
        // RECOVERY ACTION: Suggest alternatives
        $alternatives = $this->findAlternativeProducts($orderData['items']);

        return [
            'status' => 'failed',
            'reason' => 'insufficient_stock',
            'message' => $e->getMessage(),
            'alternatives' => $alternatives,
            'retry_possible' => true
        ];
    }

    private function handlePaymentFailure(PaymentFailedException $e, array $orderData)
    {
        // RECOVERY ACTION: Save order as pending
        $pendingOrder = $this->savePendingOrder($orderData);

        return [
            'status' => 'pending',
            'reason' => 'payment_failed',
            'message' => $e->getMessage(),
            'pending_order_id' => $pendingOrder->id,
            'retry_possible' => true
        ];
    }
}
```

### **5. Clean Code Practices**

#### **📝 Naming Conventions & Code Standards**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/DrugInventoryService.php`

```php
// app/Services/DrugInventoryService.php
<?php

namespace App\Services;

use App\Models\Drug;
use Carbon\Carbon;

class DrugInventoryService
{
    // CONSTANTS untuk magic numbers
    private const LOW_STOCK_THRESHOLD = 10;
    private const EXPIRY_WARNING_DAYS = 30;
    private const REORDER_MULTIPLIER = 2.5;

    /**
     * DESCRIPTIVE METHOD NAMES yang explain what they do
     */
    public function generateLowStockReport(): array
    {
        return $this->getDrugsWithStockBelowThreshold(self::LOW_STOCK_THRESHOLD);
    }

    public function generateExpiryWarningReport(): array
    {
        return $this->getDrugsExpiringWithinDays(self::EXPIRY_WARNING_DAYS);
    }

    /**
     * CLEAR PARAMETER NAMES dan return types
     */
    private function getDrugsWithStockBelowThreshold(int $threshold): array
    {
        $lowStockDrugs = Drug::where('stok', '<=', $threshold)
                            ->with('category:id,nama')
                            ->get();

        return $lowStockDrugs->map(function (Drug $drug) {
            return $this->formatDrugForReport($drug, 'low_stock');
        })->toArray();
    }

    private function getDrugsExpiringWithinDays(int $days): array
    {
        $cutoffDate = Carbon::now()->addDays($days);

        $expiringDrugs = Drug::whereNotNull('TanggalKadaluarsa')
                            ->where('TanggalKadaluarsa', '<=', $cutoffDate)
                            ->where('TanggalKadaluarsa', '>', Carbon::now())
                            ->with('category:id,nama')
                            ->get();

        return $expiringDrugs->map(function (Drug $drug) {
            return $this->formatDrugForReport($drug, 'expiring');
        })->toArray();
    }

    /**
     * SINGLE RESPONSIBILITY - Format drug data untuk reporting
     */
    private function formatDrugForReport(Drug $drug, string $alertType): array
    {
        $baseData = [
            'id' => $drug->id,
            'nama' => $drug->nama,
            'kategori' => $drug->category->nama,
            'stok' => $drug->stok,
            'harga' => $drug->harga,
            'alert_type' => $alertType
        ];

        // ADD specific data berdasarkan alert type
        if ($alertType === 'low_stock') {
            $baseData['recommended_reorder'] = $this->calculateReorderQuantity($drug);
            $baseData['days_of_stock'] = $this->calculateDaysOfStockRemaining($drug);
        }

        if ($alertType === 'expiring') {
            $baseData['expiry_date'] = $drug->TanggalKadaluarsa->format('Y-m-d');
            $baseData['days_until_expiry'] = Carbon::now()->diffInDays($drug->TanggalKadaluarsa);
            $baseData['urgency_level'] = $this->calculateExpiryUrgencyLevel($drug);
        }

        return $baseData;
    }

    /**
     * SMALL FOCUSED METHODS dengan clear purpose
     */
    private function calculateReorderQuantity(Drug $drug): int
    {
        $averageMonthlySales = $this->getAverageMonthlySales($drug->id);
        return (int) ceil($averageMonthlySales * self::REORDER_MULTIPLIER);
    }

    private function calculateDaysOfStockRemaining(Drug $drug): int
    {
        $dailySalesAverage = $this->getDailySalesAverage($drug->id);

        if ($dailySalesAverage <= 0) {
            return 999; // Unlimited if no sales
        }

        return (int) floor($drug->stok / $dailySalesAverage);
    }

    private function calculateExpiryUrgencyLevel(Drug $drug): string
    {
        $daysUntilExpiry = Carbon::now()->diffInDays($drug->TanggalKadaluarsa);

        return match(true) {
            $daysUntilExpiry <= 7 => 'critical',
            $daysUntilExpiry <= 14 => 'high',
            $daysUntilExpiry <= 30 => 'medium',
            default => 'low'
        };
    }

    /**
     * HELPER METHODS dengan descriptive names
     */
    private function getAverageMonthlySales(int $drugId): float
    {
        $monthlySales = \DB::table('purchase_items')
            ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
            ->where('purchase_items.drug_id', $drugId)
            ->where('purchases.status', 'completed')
            ->where('purchases.created_at', '>=', Carbon::now()->subMonths(6))
            ->sum('purchase_items.quantity');

        return $monthlySales / 6; // Average over 6 months
    }

    private function getDailySalesAverage(int $drugId): float
    {
        $monthlySales = $this->getAverageMonthlySales($drugId);
        return $monthlySales / 30; // Convert to daily average
    }
}
```

## 🛠️ **Latihan Praktis**

### **1. Control Structure Optimization**

Refactor complex nested conditions:

```php
// Simplify nested if-else structures
// Implement guard clauses for early returns
// Use switch/match expressions appropriately
// Optimize loop performance for large datasets
```

### **2. Function Decomposition Challenge**

Break down monolithic functions:

```php
// Identify functions with multiple responsibilities
// Extract helper functions for reusability
// Implement proper parameter passing
// Create utility functions for common operations
```

### **3. Clean Code Implementation**

Apply clean code principles:

```php
// Improve naming conventions
// Eliminate magic numbers and strings
// Reduce function complexity
// Implement proper commenting strategies
```

---

**💡 Kesimpulan:** Implementasi structured programming di ApotekPro mendemonstrasikan penggunaan control structures yang efektif, modular programming, separation of concerns, dan clean code practices yang menghasilkan kode yang readable, maintainable, dan scalable.

**🎯 Poin Pembelajaran Utama:**

-   **Control Structures** mengatur alur program dengan sequence, selection, dan iteration yang tepat
-   **Modular Programming** memecah complexity menjadi fungsi-fungsi kecil dengan single responsibility
-   **Separation of Concerns** melalui layer architecture (Controller-Service-Repository)
-   **Error Handling** yang terstruktur dengan specific exception handling dan recovery mechanisms
-   **Clean Code Practices** dengan naming conventions, constants, dan focused methods untuk maintainability

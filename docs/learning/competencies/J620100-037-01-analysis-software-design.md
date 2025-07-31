# J.620100.037.01 - Melakukan Analisis dan Perancangan Perangkat Lunak

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk melakukan analisis kebutuhan sistem dan merancang solusi perangkat lunak yang optimal. Meliputi requirement analysis, system architecture design, database design, user interface design, dan documentation yang mendukung development lifecycle.

### **Kriteria Unjuk Kerja:**

-   ✅ Melakukan requirement gathering dan analysis yang comprehensive
-   ✅ Merancang system architecture yang scalable dan maintainable
-   ✅ Mengimplementasikan database design dengan normalization dan optimization
-   ✅ Membuat design patterns dan architectural patterns yang sesuai
-   ✅ Menggunakan modeling tools dan documentation standards
-   ✅ Melakukan feasibility study dan technology selection

## 📊 **Implementasi Analysis & Design di ApotekPro**

### **1. Requirements Analysis**

#### **📝 Functional Requirements Specification**

**📂 Bukti Implementasi:**

-   **File**: `docs/requirements/functional-requirements.md`

```markdown
# Functional Requirements - ApotekPro System

## 1. USER MANAGEMENT REQUIREMENTS

### 1.1 Authentication & Authorization

-   **FR-001**: System harus mendukung multi-role authentication (Admin, Pharmacist, Cashier)
-   **FR-002**: System harus implementasi role-based access control (RBAC)
-   **FR-003**: Password harus memenuhi complexity requirements (min 8 chars, mixed case, numbers)
-   **FR-004**: System harus log semua authentication attempts untuk security audit

### 1.2 User Profile Management

-   **FR-005**: Users dapat update profile information (nama, email, phone)
-   **FR-006**: Admin dapat create, update, deactivate user accounts
-   **FR-007**: System harus track user activity logs untuk compliance

## 2. INVENTORY MANAGEMENT REQUIREMENTS

### 2.1 Drug Master Data

-   **FR-008**: System harus manage drug information (nama, deskripsi, kategori, harga)
-   **FR-009**: System harus track drug expiry dates dengan automated alerts
-   **FR-010**: System harus support drug categorization untuk easy organization
-   **FR-011**: System harus prevent duplicate drug entries

### 2.2 Stock Management

-   **FR-012**: System harus real-time stock tracking untuk accurate inventory
-   **FR-013**: System harus generate low stock alerts ketika quantity < minimum threshold
-   **FR-014**: System harus support batch stock updates untuk efficiency
-   **FR-015**: System harus maintain stock movement history untuk audit

## 3. SALES & TRANSACTION REQUIREMENTS

### 3.1 Point of Sale (POS)

-   **FR-016**: System harus support multi-item sales transactions
-   **FR-017**: System harus calculate total amount termasuk tax/discount
-   **FR-018**: System harus validate stock availability sebelum sale confirmation
-   **FR-019**: System harus generate receipt untuk customer

### 3.2 Transaction Management

-   **FR-020**: System harus support transaction status (pending, completed, cancelled)
-   **FR-021**: System harus maintain transaction history untuk reporting
-   **FR-022**: System harus support payment method tracking
-   **FR-023**: System harus handle concurrent transactions dengan proper locking

## 4. REPORTING REQUIREMENTS

### 4.1 Sales Reports

-   **FR-024**: System harus generate daily/monthly/yearly sales reports
-   **FR-025**: System harus provide best-selling drugs analysis
-   **FR-026**: System harus calculate profit margins per drug
-   **FR-027**: System harus export reports dalam multiple formats (PDF, Excel)

### 4.2 Inventory Reports

-   **FR-028**: System harus generate current stock status reports
-   **FR-029**: System harus provide expiry date tracking reports
-   **FR-030**: System harus calculate inventory valuation reports
-   **FR-031**: System harus track drug movement patterns

## 5. SYSTEM INTEGRATION REQUIREMENTS

### 5.1 External Systems

-   **FR-032**: System harus integrate dengan pharmacy regulations database
-   **FR-033**: System harus support API integration untuk third-party systems
-   **FR-034**: System harus backup data secara automated
-   **FR-035**: System harus sync data dengan government reporting systems
```

#### **⚡ Non-Functional Requirements**

**📂 Bukti Implementasi:**

-   **File**: `docs/requirements/non-functional-requirements.md`

```markdown
# Non-Functional Requirements - ApotekPro System

## 1. PERFORMANCE REQUIREMENTS

### 1.1 Response Time

-   **NFR-001**: Web pages harus load dalam < 2 seconds under normal load
-   **NFR-002**: Database queries harus execute dalam < 100ms untuk simple operations
-   **NFR-003**: Report generation harus complete dalam < 10 seconds untuk monthly reports
-   **NFR-004**: API responses harus return dalam < 500ms untuk CRUD operations

### 1.2 Throughput

-   **NFR-005**: System harus handle minimum 100 concurrent users
-   **NFR-006**: System harus process minimum 1000 transactions per hour
-   **NFR-007**: Database harus support minimum 10,000 drug records efficiently
-   **NFR-008**: File uploads harus support files up to 5MB

### 1.3 Scalability

-   **NFR-009**: Architecture harus support horizontal scaling untuk increased load
-   **NFR-010**: Database design harus accommodate 10x growth dalam data volume
-   **NFR-011**: System harus support multi-tenant architecture untuk future expansion

## 2. SECURITY REQUIREMENTS

### 2.1 Authentication & Authorization

-   **NFR-012**: All user sessions harus expire after 8 hours of inactivity
-   **NFR-013**: System harus implement CSRF protection untuk all state-changing operations
-   **NFR-014**: Passwords harus encrypted menggunakan industry-standard algorithms (bcrypt)
-   **NFR-015**: System harus implement rate limiting untuk prevent brute force attacks

### 2.2 Data Protection

-   **NFR-016**: Sensitive data harus encrypted at rest menggunakan AES-256
-   **NFR-017**: All communications harus use HTTPS/TLS 1.3
-   **NFR-018**: System harus implement input validation untuk prevent injection attacks
-   **NFR-019**: Personal data harus comply dengan Indonesian privacy regulations

### 2.3 Audit & Compliance

-   **NFR-020**: System harus log all administrative actions untuk compliance
-   **NFR-021**: Access logs harus retained untuk minimum 1 year
-   **NFR-022**: System harus comply dengan pharmacy regulatory requirements
-   **NFR-023**: Data backup harus encrypted dan stored securely offsite

## 3. USABILITY REQUIREMENTS

### 3.1 User Interface

-   **NFR-024**: Interface harus responsive dan usable pada mobile devices
-   **NFR-025**: System harus support keyboard navigation untuk accessibility
-   **NFR-026**: Error messages harus clear dan actionable untuk users
-   **NFR-027**: Interface harus follow Indonesian language standards

### 3.2 User Experience

-   **NFR-028**: Critical operations harus require confirmation dialogs
-   **NFR-029**: System harus provide real-time feedback untuk long-running operations
-   **NFR-030**: Navigation harus intuitive dengan maximum 3 clicks untuk any function
-   **NFR-031**: System harus support undo functionality untuk critical operations

## 4. RELIABILITY REQUIREMENTS

### 4.1 Availability

-   **NFR-032**: System harus maintain 99.5% uptime during business hours
-   **NFR-033**: Planned maintenance downtime tidak boleh exceed 4 hours per month
-   **NFR-034**: System harus recover dari failures dalam < 5 minutes
-   **NFR-035**: Critical functions harus remain available during partial system failures

### 4.2 Data Integrity

-   **NFR-036**: System harus implement database transactions untuk data consistency
-   **NFR-037**: Automated backups harus run daily dengan verification
-   **NFR-038**: System harus detect dan handle data corruption gracefully
-   **NFR-039**: Stock quantities harus always accurate dengan real-time updates

## 5. MAINTAINABILITY REQUIREMENTS

### 5.1 Code Quality

-   **NFR-040**: Code coverage harus minimum 80% untuk unit tests
-   **NFR-041**: Code harus follow PSR-12 coding standards untuk PHP
-   **NFR-042**: Database schema changes harus versioned dengan migrations
-   **NFR-043**: API documentation harus auto-generated dan up-to-date

### 5.2 Deployment & Operations

-   **NFR-044**: System harus support automated deployment dengan zero downtime
-   **NFR-045**: Configuration harus externalized untuk different environments
-   **NFR-046**: System harus provide health check endpoints untuk monitoring
-   **NFR-047**: Logs harus structured dan searchable untuk troubleshooting
```

### **2. System Architecture Design**

#### **🏗️ High-Level Architecture**

**📂 Bukti Implementasi:**

-   **File**: `docs/architecture/system-architecture.md`

```markdown
# System Architecture - ApotekPro

## 1. ARCHITECTURE OVERVIEW

### 1.1 Architectural Style

-   **Layered Architecture**: Separation of concerns dengan clear layer boundaries
-   **MVC Pattern**: Model-View-Controller untuk web application structure
-   **Repository Pattern**: Data access abstraction untuk database operations
-   **Service Layer Pattern**: Business logic encapsulation

### 1.2 Technology Stack
```

┌─────────────────────────────────────────────────────────┐
│ PRESENTATION LAYER │
├─────────────────────────────────────────────────────────┤
│ Web Browser │ Mobile App │ API Clients │ Admin Panel │
│ (HTML/CSS/JS) │ (Future) │ (REST/JSON) │ (Blade Views) │
└─────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────┐
│ APPLICATION LAYER │
├─────────────────────────────────────────────────────────┤
│ Laravel 10.x Framework (PHP 8.1+) │
│ │
│ ┌─────────────┐ ┌─────────────┐ ┌─────────────────────┐ │
│ │ Controllers │ │ Middleware │ │ Form Requests │ │
│ │ │ │ │ │ (Validation) │ │
│ └─────────────┘ └─────────────┘ └─────────────────────┘ │
│ │
│ ┌─────────────┐ ┌─────────────┐ ┌─────────────────────┐ │
│ │ API Routes │ │ Web Routes │ │ Event Listeners │ │
│ │ │ │ │ │ │ │
│ └─────────────┘ └─────────────┘ └─────────────────────┘ │
└─────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────┐
│ BUSINESS LAYER │
├─────────────────────────────────────────────────────────┤
│ Service Classes │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ DrugService │ │ InventoryService │ │
│ │ - create() │ │ - updateStock() │ │
│ │ - update() │ │ - checkLowStock() │ │
│ │ - delete() │ │ - generateAlerts() │ │
│ │ - search() │ │ │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ PurchaseService │ │ ReportService │ │
│ │ - createOrder() │ │ - generateSalesReport() │ │
│ │ - processPayment()│ │ - generateInventoryReport() │ │
│ │ - updateStock() │ │ - exportToPDF() │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ UserService │ │ NotificationService │ │
│ │ - authenticate()│ │ - sendAlert() │ │
│ │ - authorize() │ │ - emailNotification() │ │
│ │ - manageRoles() │ │ - smsNotification() │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────┐
│ DATA ACCESS LAYER │
├─────────────────────────────────────────────────────────┤
│ Repository Pattern │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ DrugRepository │ │ PurchaseRepository │ │
│ │ - find() │ │ - create() │ │
│ │ - create() │ │ - findByStatus() │ │
│ │ - update() │ │ - findByDateRange() │ │
│ │ - delete() │ │ - getStatistics() │ │
│ │ - search() │ │ │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ UserRepository │ │ CategoryRepository │ │
│ │ - findByEmail() │ │ - getAllActive() │ │
│ │ - create() │ │ - create() │ │
│ │ - updateRole() │ │ - update() │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
│ │
│ Eloquent ORM Models │
│ ┌─────────────────────────────────────────────────────┐ │
│ │ Drug │ User │ Purchase │ Category │ PurchaseItem │ │
│ └─────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────┐
│ PERSISTENCE LAYER │
├─────────────────────────────────────────────────────────┤
│ MySQL Database │
│ │
│ ┌─────────────────────────────────────────────────────┐ │
│ │ Core Tables │ │
│ │ ┌─────────────┐ ┌─────────────┐ ┌─────────────────┐ │ │
│ │ │ users │ │ categories │ │ drugs │ │ │
│ │ │ │ │ │ │ │ │ │
│ │ └─────────────┘ └─────────────┘ └─────────────────┘ │ │
│ │ │ │
│ │ ┌─────────────┐ ┌─────────────┐ ┌─────────────────┐ │ │
│ │ │ purchases │ │purchase_items│ │ stock_logs │ │ │
│ │ │ │ │ │ │ │ │ │
│ │ └─────────────┘ └─────────────┘ └─────────────────┘ │ │
│ └─────────────────────────────────────────────────────┘ │
│ │
│ ┌─────────────────────────────────────────────────────┐ │
│ │ Support Tables │ │
│ │ ┌─────────────┐ ┌─────────────┐ ┌─────────────────┐ │ │
│ │ │ audit_logs │ │ failed_jobs │ │ migrations │ │ │
│ │ │ │ │ │ │ │ │ │
│ │ └─────────────┘ └─────────────┘ └─────────────────┘ │ │
│ └─────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘

```

### 1.3 Cross-Cutting Concerns

```

┌─────────────────────────────────────────────────────────┐
│ CROSS-CUTTING SERVICES │
├─────────────────────────────────────────────────────────┤
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ Security │ │ Logging │ │
│ │ - Authentication│ │ - Application Logs │ │
│ │ - Authorization │ │ - Audit Logs │ │
│ │ - CSRF Protection│ │ - Error Tracking │ │
│ │ - Input Validation│ │ - Performance Monitoring │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ Caching │ │ Configuration │ │
│ │ - Redis Cache │ │ - Environment Variables │ │
│ │ - Query Cache │ │ - Feature Flags │ │
│ │ - View Cache │ │ - Application Settings │ │
│ │ - Session Cache │ │ │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
│ │
│ ┌─────────────────┐ ┌─────────────────────────────────┐ │
│ │ Queue System │ │ File Storage │ │
│ │ - Job Processing│ │ - Local Storage │ │
│ │ - Email Queue │ │ - Cloud Storage (Future) │ │
│ │ - Report Queue │ │ - Backup Storage │ │
│ │ - Failed Jobs │ │ │ │
│ └─────────────────┘ └─────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘

````

## 2. DESIGN PATTERNS IMPLEMENTATION

### 2.1 Repository Pattern
```php
interface DrugRepositoryInterface
{
    public function find(int $id): ?Drug;
    public function create(array $data): Drug;
    public function update(Drug $drug, array $data): Drug;
    public function delete(Drug $drug): bool;
    public function search(array $criteria): Collection;
}

class EloquentDrugRepository implements DrugRepositoryInterface
{
    // Implementation with Eloquent ORM
}
````

### 2.2 Service Layer Pattern

```php
class DrugService
{
    public function __construct(
        private DrugRepositoryInterface $drugRepository,
        private InventoryService $inventoryService,
        private NotificationService $notificationService
    ) {}

    public function createDrug(array $data): Drug
    {
        // Business logic here
        // Validation, transformation, etc.
    }
}
```

### 2.3 Factory Pattern

```php
class ReportFactory
{
    public static function create(string $type): ReportInterface
    {
        return match($type) {
            'sales' => new SalesReport(),
            'inventory' => new InventoryReport(),
            'profit' => new ProfitReport(),
            default => throw new InvalidArgumentException()
        };
    }
}
```

````

#### **🔧 Detailed Component Design**

**📂 Bukti Implementasi:**
- **File**: `app/Services/ArchitectureService.php`

```php
// app/Services/ArchitectureService.php
<?php

namespace App\Services;

use App\Repositories\Interfaces\DrugRepositoryInterface;
use App\Repositories\Interfaces\PurchaseRepositoryInterface;
use App\Events\StockUpdated;
use App\Events\LowStockAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * ARCHITECTURE SERVICE
 * Demonstrasi implementation dari architectural patterns
 * dan design principles dalam real business scenario
 */
class ArchitectureService
{
    public function __construct(
        private DrugRepositoryInterface $drugRepository,
        private PurchaseRepositoryInterface $purchaseRepository,
        private InventoryService $inventoryService,
        private NotificationService $notificationService
    ) {}

    /**
     * COMPLEX BUSINESS OPERATION dengan multiple design patterns
     * Mendemonstrasikan:
     * - Transaction management
     * - Event-driven architecture
     * - Caching strategy
     * - Error handling
     * - Logging & monitoring
     */
    public function processPurchaseTransaction(array $purchaseData): array
    {
        $transactionId = uniqid('txn_');

        Log::info('Processing purchase transaction', [
            'transaction_id' => $transactionId,
            'items_count' => count($purchaseData['items']),
            'user_id' => auth()->id()
        ]);

        try {
            // START database transaction untuk data consistency
            DB::beginTransaction();

            // STEP 1: Validate stock availability
            $validationResults = $this->validateStockAvailability($purchaseData['items']);
            if (!$validationResults['is_valid']) {
                throw new \Exception('Insufficient stock: ' . $validationResults['message']);
            }

            // STEP 2: Create purchase record
            $purchase = $this->purchaseRepository->create([
                'user_id' => auth()->id(),
                'status' => 'processing',
                'total_amount' => 0, // Will be calculated
                'transaction_id' => $transactionId
            ]);

            // STEP 3: Process each item dengan optimistic locking
            $totalAmount = 0;
            $processedItems = [];

            foreach ($purchaseData['items'] as $item) {
                $result = $this->processIndividualItem($purchase->id, $item);
                $totalAmount += $result['subtotal'];
                $processedItems[] = $result;
            }

            // STEP 4: Update total amount
            $this->purchaseRepository->update($purchase, [
                'total_amount' => $totalAmount,
                'status' => 'completed'
            ]);

            // STEP 5: Update inventory levels
            foreach ($processedItems as $item) {
                $this->inventoryService->updateStock(
                    $item['drug_id'],
                    -$item['quantity']
                );
            }

            // COMMIT transaction setelah semua operations berhasil
            DB::commit();

            // FIRE events untuk decoupled notifications
            event(new StockUpdated($processedItems));

            // CHECK for low stock alerts
            $this->checkLowStockAlerts($processedItems);

            // INVALIDATE relevant caches
            $this->invalidateCaches($processedItems);

            Log::info('Purchase transaction completed successfully', [
                'transaction_id' => $transactionId,
                'purchase_id' => $purchase->id,
                'total_amount' => $totalAmount
            ]);

            return [
                'success' => true,
                'purchase_id' => $purchase->id,
                'transaction_id' => $transactionId,
                'total_amount' => $totalAmount,
                'items_processed' => count($processedItems)
            ];

        } catch (\Exception $e) {
            // ROLLBACK transaction pada error
            DB::rollback();

            Log::error('Purchase transaction failed', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'transaction_id' => $transactionId
            ];
        }
    }

    /**
     * STOCK VALIDATION dengan caching optimization
     */
    private function validateStockAvailability(array $items): array
    {
        $invalidItems = [];

        foreach ($items as $item) {
            // CACHE stock levels untuk performance
            $cacheKey = "drug_stock_{$item['drug_id']}";
            $currentStock = Cache::remember($cacheKey, 300, function() use ($item) {
                $drug = $this->drugRepository->find($item['drug_id']);
                return $drug ? $drug->stok : 0;
            });

            if ($currentStock < $item['quantity']) {
                $invalidItems[] = [
                    'drug_id' => $item['drug_id'],
                    'requested' => $item['quantity'],
                    'available' => $currentStock
                ];
            }
        }

        return [
            'is_valid' => empty($invalidItems),
            'invalid_items' => $invalidItems,
            'message' => empty($invalidItems) ? 'All items available' : 'Some items have insufficient stock'
        ];
    }

    /**
     * INDIVIDUAL ITEM PROCESSING dengan error handling
     */
    private function processIndividualItem(int $purchaseId, array $item): array
    {
        // GET drug information dengan fresh data
        $drug = $this->drugRepository->find($item['drug_id']);

        if (!$drug) {
            throw new \Exception("Drug with ID {$item['drug_id']} not found");
        }

        // CALCULATE subtotal
        $subtotal = $drug->harga * $item['quantity'];

        // CREATE purchase item record
        $purchaseItem = DB::table('purchase_items')->insertGetId([
            'purchase_id' => $purchaseId,
            'drug_id' => $item['drug_id'],
            'quantity' => $item['quantity'],
            'price' => $drug->harga,
            'subtotal' => $subtotal,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return [
            'purchase_item_id' => $purchaseItem,
            'drug_id' => $item['drug_id'],
            'quantity' => $item['quantity'],
            'price' => $drug->harga,
            'subtotal' => $subtotal
        ];
    }

    /**
     * LOW STOCK ALERT SYSTEM dengan event-driven approach
     */
    private function checkLowStockAlerts(array $processedItems): void
    {
        $lowStockThreshold = config('inventory.low_stock_threshold', 10);
        $alertItems = [];

        foreach ($processedItems as $item) {
            $drug = $this->drugRepository->find($item['drug_id']);
            $newStock = $drug->stok - $item['quantity'];

            if ($newStock <= $lowStockThreshold) {
                $alertItems[] = [
                    'drug_id' => $item['drug_id'],
                    'drug_name' => $drug->nama,
                    'current_stock' => $newStock,
                    'threshold' => $lowStockThreshold
                ];
            }
        }

        if (!empty($alertItems)) {
            event(new LowStockAlert($alertItems));
        }
    }

    /**
     * CACHE INVALIDATION strategy
     */
    private function invalidateCaches(array $processedItems): void
    {
        // INVALIDATE drug-specific caches
        foreach ($processedItems as $item) {
            Cache::forget("drug_stock_{$item['drug_id']}");
            Cache::forget("drug_details_{$item['drug_id']}");
        }

        // INVALIDATE aggregate caches
        Cache::forget('total_inventory_value');
        Cache::forget('low_stock_count');
        Cache::forget('recent_transactions');

        // TAG-based cache invalidation (if using tagged cache)
        Cache::tags(['inventory', 'transactions'])->flush();
    }

    /**
     * ANALYTICS & REPORTING dengan complex queries
     */
    public function generateSalesAnalytics(array $filters = []): array
    {
        $cacheKey = 'sales_analytics_' . md5(serialize($filters));

        return Cache::remember($cacheKey, 3600, function() use ($filters) {
            // COMPLEX aggregation query
            $baseQuery = DB::table('purchases as p')
                ->join('purchase_items as pi', 'p.id', '=', 'pi.purchase_id')
                ->join('drugs as d', 'pi.drug_id', '=', 'd.id')
                ->join('categories as c', 'd.kategori_id', '=', 'c.id')
                ->where('p.status', 'completed');

            // APPLY filters dynamically
            if (!empty($filters['date_from'])) {
                $baseQuery->where('p.created_at', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $baseQuery->where('p.created_at', '<=', $filters['date_to']);
            }

            if (!empty($filters['category_id'])) {
                $baseQuery->where('c.id', $filters['category_id']);
            }

            // SALES by category
            $salesByCategory = (clone $baseQuery)
                ->select(
                    'c.nama as category_name',
                    DB::raw('SUM(pi.quantity) as total_quantity'),
                    DB::raw('SUM(pi.subtotal) as total_revenue'),
                    DB::raw('COUNT(DISTINCT p.id) as transaction_count'),
                    DB::raw('AVG(pi.price) as avg_price')
                )
                ->groupBy('c.id', 'c.nama')
                ->orderBy('total_revenue', 'desc')
                ->get();

            // TOP selling drugs
            $topSellingDrugs = (clone $baseQuery)
                ->select(
                    'd.nama as drug_name',
                    'c.nama as category_name',
                    DB::raw('SUM(pi.quantity) as total_sold'),
                    DB::raw('SUM(pi.subtotal) as revenue'),
                    DB::raw('AVG(pi.price) as avg_price')
                )
                ->groupBy('d.id', 'd.nama', 'c.nama')
                ->orderBy('total_sold', 'desc')
                ->limit(10)
                ->get();

            // DAILY sales trend
            $dailySales = (clone $baseQuery)
                ->select(
                    DB::raw('DATE(p.created_at) as sale_date'),
                    DB::raw('SUM(pi.subtotal) as daily_revenue'),
                    DB::raw('COUNT(DISTINCT p.id) as transaction_count'),
                    DB::raw('SUM(pi.quantity) as items_sold')
                )
                ->groupBy(DB::raw('DATE(p.created_at)'))
                ->orderBy('sale_date', 'desc')
                ->limit(30)
                ->get();

            // CALCULATE trends dan insights
            $totalRevenue = $salesByCategory->sum('total_revenue');
            $totalTransactions = $salesByCategory->sum('transaction_count');
            $avgTransactionValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

            return [
                'summary' => [
                    'total_revenue' => $totalRevenue,
                    'total_transactions' => $totalTransactions,
                    'avg_transaction_value' => round($avgTransactionValue, 2),
                    'total_items_sold' => $salesByCategory->sum('total_quantity')
                ],
                'sales_by_category' => $salesByCategory,
                'top_selling_drugs' => $topSellingDrugs,
                'daily_trend' => $dailySales,
                'generated_at' => now()->toISOString()
            ];
        });
    }

    /**
     * SYSTEM HEALTH MONITORING
     */
    public function getSystemHealthMetrics(): array
    {
        return [
            'database' => $this->checkDatabaseHealth(),
            'cache' => $this->checkCacheHealth(),
            'storage' => $this->checkStorageHealth(),
            'queue' => $this->checkQueueHealth(),
            'performance' => $this->getPerformanceMetrics()
        ];
    }

    private function checkDatabaseHealth(): array
    {
        try {
            $start = microtime(true);
            DB::select('SELECT 1');
            $responseTime = (microtime(true) - $start) * 1000; // Convert to milliseconds

            return [
                'status' => 'healthy',
                'response_time_ms' => round($responseTime, 2),
                'connections' => DB::select('SHOW STATUS LIKE "Threads_connected"')[0]->Value ?? 'unknown'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage()
            ];
        }
    }

    private function checkCacheHealth(): array
    {
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'test_value', 60);
            $retrieved = Cache::get($testKey);
            Cache::forget($testKey);

            return [
                'status' => $retrieved === 'test_value' ? 'healthy' : 'error',
                'driver' => config('cache.default')
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage()
            ];
        }
    }

    private function checkStorageHealth(): array
    {
        $diskSpace = disk_free_space(storage_path());
        $totalSpace = disk_total_space(storage_path());
        $usagePercentage = (1 - $diskSpace / $totalSpace) * 100;

        return [
            'status' => $usagePercentage < 90 ? 'healthy' : 'warning',
            'disk_usage_percentage' => round($usagePercentage, 2),
            'free_space_gb' => round($diskSpace / (1024 * 1024 * 1024), 2)
        ];
    }

    private function checkQueueHealth(): array
    {
        try {
            $failedJobs = DB::table('failed_jobs')->count();
            $pendingJobs = DB::table('jobs')->count();

            return [
                'status' => $failedJobs < 10 ? 'healthy' : 'warning',
                'failed_jobs' => $failedJobs,
                'pending_jobs' => $pendingJobs
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage()
            ];
        }
    }

    private function getPerformanceMetrics(): array
    {
        return [
            'memory_usage_mb' => round(memory_get_usage(true) / (1024 * 1024), 2),
            'memory_peak_mb' => round(memory_get_peak_usage(true) / (1024 * 1024), 2),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'uptime_hours' => round((time() - $_SERVER['REQUEST_TIME_FLOAT']) / 3600, 2)
        ];
    }
}
````

### **3. Database Design & Optimization**

#### **📊 Entity Relationship Design**

**📂 Bukti Implementasi:**

-   **File**: `docs/database/erd-design.md`

```markdown
# Entity Relationship Diagram - ApotekPro

## 1. CORE ENTITIES

### 1.1 Entity Definitions
```

┌─────────────────────────────────────────────────────────────────┐
│ USERS │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ │ name │ varchar(255) │ NOT NULL │
│ │ email │ varchar(255) │ NOT NULL UNIQUE │
│ │ email_verified_at │ timestamp │ NULL │
│ │ password │ varchar(255) │ NOT NULL │
│ │ role │ enum │ DEFAULT 'cashier' │
│ │ phone │ varchar(20) │ NULL │
│ │ is_active │ boolean │ DEFAULT true │
│ │ last_login_at │ timestamp │ NULL │
│ │ remember_token │ varchar(100) │ NULL │
│ │ created_at │ timestamp │ NULL │
│ │ updated_at │ timestamp │ NULL │
└─────────────────────────────────────────────────────────────────┘
│
│ 1:N (created_by)
▼
┌─────────────────────────────────────────────────────────────────┐
│ CATEGORIES │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ │ nama │ varchar(255) │ NOT NULL │
│ │ deskripsi │ text │ NULL │
│ FK │ created_by │ bigint unsigned │ NOT NULL │
│ │ is_active │ boolean │ DEFAULT true │
│ │ created_at │ timestamp │ NULL │
│ │ updated_at │ timestamp │ NULL │
└─────────────────────────────────────────────────────────────────┘
│
│ 1:N
▼
┌─────────────────────────────────────────────────────────────────┐
│ DRUGS │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ │ nama │ varchar(255) │ NOT NULL │
│ │ deskripsi │ text │ NOT NULL │
│ │ harga │ decimal(10,2) │ NOT NULL │
│ │ stok │ int │ DEFAULT 0 │
│ FK │ kategori_id │ bigint unsigned │ NOT NULL │
│ │ TanggalKadaluarsa │ date │ NULL │
│ │ barcode │ varchar(100) │ NULL UNIQUE │
│ │ minimum_stock │ int │ DEFAULT 10 │
│ │ supplier_info │ json │ NULL │
│ │ deleted_at │ timestamp │ NULL │
│ │ created_at │ timestamp │ NULL │
│ │ updated_at │ timestamp │ NULL │
│ │ │ │ │
│ │ INDEX (nama) │ │ │
│ │ INDEX (kategori_id) │ │ │
│ │ INDEX (TanggalKadaluarsa) │ │ │
│ │ INDEX (stok) │ │ │
│ │ FULLTEXT (nama, deskripsi) │ │ │
└─────────────────────────────────────────────────────────────────┘
│
│ N:M (through purchase_items)
▼
┌─────────────────────────────────────────────────────────────────┐
│ PURCHASES │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ FK │ user_id │ bigint unsigned │ NOT NULL │
│ │ customer_name │ varchar(255) │ NULL │
│ │ customer_phone │ varchar(20) │ NULL │
│ │ total_amount │ decimal(12,2) │ NOT NULL │
│ │ payment_method │ enum │ DEFAULT 'cash' │
│ │ status │ enum │ DEFAULT 'pending' │
│ │ transaction_id │ varchar(100) │ UNIQUE │
│ │ receipt_number │ varchar(50) │ UNIQUE │
│ │ notes │ text │ NULL │
│ │ processed_at │ timestamp │ NULL │
│ │ created_at │ timestamp │ NULL │
│ │ updated_at │ timestamp │ NULL │
│ │ │ │ │
│ │ INDEX (user_id) │ │ │
│ │ INDEX (status) │ │ │
│ │ INDEX (created_at) │ │ │
│ │ INDEX (transaction_id) │ │ │
└─────────────────────────────────────────────────────────────────┘
│
│ 1:N
▼
┌─────────────────────────────────────────────────────────────────┐
│ PURCHASE_ITEMS │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ FK │ purchase_id │ bigint unsigned │ NOT NULL │
│ FK │ drug_id │ bigint unsigned │ NOT NULL │
│ │ quantity │ int │ NOT NULL │
│ │ price │ decimal(10,2) │ NOT NULL │
│ │ subtotal │ decimal(12,2) │ NOT NULL │
│ │ discount_percentage │ decimal(5,2) │ DEFAULT 0 │
│ │ created_at │ timestamp │ NULL │
│ │ updated_at │ timestamp │ NULL │
│ │ │ │ │
│ │ UNIQUE (purchase_id, drug_id) │ │ │
│ │ INDEX (purchase_id) │ │ │
│ │ INDEX (drug_id) │ │ │
│ │ INDEX (created_at) │ │ │
└─────────────────────────────────────────────────────────────────┘

```

### 1.2 Supporting Tables
```

┌─────────────────────────────────────────────────────────────────┐
│ STOCK_LOGS │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ FK │ drug_id │ bigint unsigned │ NOT NULL │
│ FK │ user_id │ bigint unsigned │ NOT NULL │
│ │ operation_type │ enum │ NOT NULL │
│ │ old_stock │ int │ NOT NULL │
│ │ new_stock │ int │ NOT NULL │
│ │ change_amount │ int │ NOT NULL │
│ │ reason │ varchar(255) │ NULL │
│ │ reference_type │ varchar(50) │ NULL │
│ │ reference_id │ bigint unsigned │ NULL │
│ │ created_at │ timestamp │ NULL │
│ │ │ │ │
│ │ INDEX (drug_id) │ │ │
│ │ INDEX (user_id) │ │ │
│ │ INDEX (created_at) │ │ │
│ │ INDEX (operation_type) │ │ │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ AUDIT_LOGS │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ bigint unsigned │ AUTO_INCREMENT │
│ FK │ user_id │ bigint unsigned │ NULL │
│ │ action │ varchar(100) │ NOT NULL │
│ │ model_type │ varchar(100) │ NULL │
│ │ model_id │ bigint unsigned │ NULL │
│ │ old_values │ json │ NULL │
│ │ new_values │ json │ NULL │
│ │ ip_address │ varchar(45) │ NULL │
│ │ user_agent │ text │ NULL │
│ │ created_at │ timestamp │ NULL │
│ │ │ │ │
│ │ INDEX (user_id) │ │ │
│ │ INDEX (action) │ │ │
│ │ INDEX (model_type, model_id) │ │ │
│ │ INDEX (created_at) │ │ │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ NOTIFICATIONS │
├─────────────────────────────────────────────────────────────────┤
│ PK │ id │ char(36) │ PRIMARY KEY │
│ │ type │ varchar(255) │ NOT NULL │
│ FK │ notifiable_id │ bigint unsigned │ NOT NULL │
│ │ notifiable_type │ varchar(255) │ NOT NULL │
│ │ data │ text │ NOT NULL │
│ │ read_at │ timestamp │ NULL │
│ │ created_at │ timestamp │ NULL │
│ │ updated_at │ timestamp │ NULL │
│ │ │ │ │
│ │ INDEX (notifiable_id, notifiable_type) │ │
│ │ INDEX (read_at) │ │ │
│ │ INDEX (created_at) │ │ │
└─────────────────────────────────────────────────────────────────┘

```

## 2. RELATIONSHIPS & CONSTRAINTS

### 2.1 Foreign Key Relationships
- users.id → categories.created_by (1:N)
- categories.id → drugs.kategori_id (1:N)
- users.id → purchases.user_id (1:N)
- purchases.id → purchase_items.purchase_id (1:N)
- drugs.id → purchase_items.drug_id (1:N)
- drugs.id → stock_logs.drug_id (1:N)
- users.id → stock_logs.user_id (1:N)
- users.id → audit_logs.user_id (1:N)

### 2.2 Business Rules & Constraints
- Drugs.stok >= 0 (non-negative stock)
- Drugs.harga > 0 (positive price)
- Purchase_items.quantity > 0 (positive quantity)
- Purchase_items.price >= 0 (non-negative price)
- Unique constraint pada (purchase_id, drug_id) untuk prevent duplicates
```

## 🛠️ **Latihan Praktis**

### **1. Requirements Analysis Exercise**

Lakukan comprehensive requirements gathering:

```markdown
# Stakeholder interviews

# Use case analysis

# User story mapping

# Acceptance criteria definition
```

### **2. Architecture Design Challenge**

Rancang system architecture untuk:

```markdown
# Scalability requirements

# Performance optimization

# Security implementation

# Integration planning
```

### **3. Database Design Project**

Implementasikan complete database design:

```sql
-- Entity relationship modeling
-- Normalization process
-- Index optimization
-- Constraint implementation
```

---

**💡 Kesimpulan:** Analysis dan design ApotekPro mendemonstrasikan systematic approach untuk software development lifecycle, mulai dari requirements gathering hingga detailed technical design dengan focus pada scalability, maintainability, dan business alignment.

**🎯 Poin Pembelajaran Utama:**

-   **Requirements Analysis** memberikan foundation untuk accurate system development
-   **System Architecture** memastikan scalable dan maintainable solution design
-   **Database Design** mengoptimalkan data integrity dan performance
-   **Design Patterns** meningkatkan code quality dan development efficiency
-   **Documentation Standards** mendukung team collaboration dan knowledge transfer

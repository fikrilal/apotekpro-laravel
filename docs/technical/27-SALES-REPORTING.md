# 📊 Sales Reporting System

## Overview

The Sales Reporting System provides comprehensive analytics and insights for pharmacy purchase operations. This module allows users to analyze purchase patterns, supplier performance, and drug popularity through an intuitive dashboard interface.

## Features

### 🔍 **Advanced Filtering**

-   **Date Range Selection**: Filter reports by custom date ranges
-   **Supplier Filtering**: View data for specific suppliers
-   **Real-time Updates**: Dynamic filtering with instant results

### 📈 **Key Metrics Dashboard**

-   **Total Purchases**: Count of purchase orders in selected period
-   **Total Amount**: Sum of all purchase values with proper Indonesian currency formatting
-   **Average Order Value**: Mean purchase order value for performance tracking
-   **Date Range Summary**: Visual confirmation of selected reporting period

### 🏆 **Analytics Widgets**

-   **Top Suppliers**: Ranked by order count and total spending
-   **Most Purchased Drugs**: Popular medications by quantity and value
-   **Interactive Rankings**: Gold, silver, bronze styling for top performers

### 📋 **Detailed Purchase Table**

-   **Comprehensive Order Information**: Receipt numbers, dates, suppliers
-   **Financial Details**: Item counts, total amounts with discount calculations
-   **Action Links**: View details and receipt generation
-   **Pagination**: Efficient handling of large datasets

## Database Schema

### Tables Used

#### **pembelian** (Purchase Header)

```sql
- Nota (VARCHAR) - Primary Key, Purchase Receipt Number
- TglNota (DATE) - Transaction Date
- KdSupplier (VARCHAR) - Supplier Code (Foreign Key)
- Diskon (DECIMAL) - Discount Amount
- timestamps - Created/Updated timestamps
```

#### **pembelian_detail** (Purchase Line Items)

```sql
- Nota (VARCHAR) - Foreign Key to pembelian.Nota
- KdObat (VARCHAR) - Drug Code (Foreign Key)
- Jumlah (INTEGER) - Quantity Purchased
- timestamps - Created/Updated timestamps
- PRIMARY KEY (Nota, KdObat) - Composite primary key
```

#### **tabel_obat** (Drug Catalog)

```sql
- KdObat (VARCHAR) - Primary Key, Drug Code
- NmObat (VARCHAR) - Drug Name
- HargaBeli (DECIMAL) - Purchase Price
- Other drug-related fields...
```

#### **tabel_supplier** (Supplier Information)

```sql
- KdSupplier (VARCHAR) - Primary Key, Supplier Code
- NmSupplier (VARCHAR) - Supplier Name
- Other supplier-related fields...
```

## Implementation Details

### Controller: `ReportController.php`

#### **Main Method: `salesReport(Request $request)`**

**Purpose**: Generate comprehensive sales analytics with filtering capabilities

**Key Features**:

-   Date range validation and filtering
-   Supplier-specific analytics
-   Purchase total calculations using drug purchase prices
-   Top suppliers ranking by order count and spending
-   Most purchased drugs analysis
-   Pagination support

**Calculation Logic**:

```php
// Total calculation for each purchase
$subtotal = $purchase->purchaseDetails->sum(function ($detail) {
    return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
});
$total = $subtotal - ($purchase->Diskon ?? 0);
```

**Query Optimization**:

-   Eager loading relationships (`supplier`, `purchaseDetails.drug`)
-   Efficient aggregation using Laravel Query Builder
-   Proper indexing on date and supplier fields

### Models

#### **Purchase Model**

-   **Table**: `pembelian`
-   **Primary Key**: `Nota` (string, non-incrementing)
-   **Relationships**:
    -   `belongsTo(Supplier::class, 'KdSupplier', 'KdSupplier')`
    -   `hasMany(PurchaseDetail::class, 'Nota', 'Nota')`

#### **PurchaseDetail Model**

-   **Table**: `pembelian_detail`
-   **Primary Key**: Composite `['Nota', 'KdObat']`
-   **Relationships**:
    -   `belongsTo(Purchase::class, 'Nota', 'Nota')`
    -   `belongsTo(Drug::class, 'KdObat', 'KdObat')`

### Routes

```php
// Sales Report Routes
Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
Route::get('/reports/sales/export', [ReportController::class, 'exportSalesReport'])->name('reports.sales.export');
```

### View: `reports/sales.blade.php`

**Layout Structure**:

1. **Header Section**: Title, breadcrumbs, action buttons
2. **Filter Panel**: Date range and supplier selection
3. **Metrics Cards**: Key performance indicators
4. **Analytics Widgets**: Top suppliers and drugs
5. **Data Table**: Detailed purchase orders with pagination

**Styling Features**:

-   Bootstrap 5 responsive design
-   Gradient backgrounds and hover effects
-   Custom metric card animations
-   Color-coded ranking badges
-   Print-friendly CSS

## Usage Guide

### Accessing Sales Reports

1. **Navigation**: Dashboard → Reports → Sales Report
2. **URL**: `http://your-domain/reports/sales`
3. **Permissions**: Admin/Manager access required

### Filtering Data

1. **Date Range**:

    - Select start and end dates
    - Defaults to current month
    - Automatic validation (start ≤ end)

2. **Supplier Filter**:

    - Dropdown with all active suppliers
    - "All Suppliers" option for comprehensive view

3. **Apply Filters**: Click "Filter" button to update results

### Interpreting Results

#### **Metrics Cards**

-   **Total Purchases**: Number of purchase orders in period
-   **Total Amount**: Sum of all purchases minus discounts
-   **Average Order**: Mean order value for efficiency tracking
-   **Date Range**: Confirmation of selected period

#### **Top Suppliers**

-   Ranked by order count (frequency of orders)
-   Shows total spending per supplier
-   Gold/Silver/Bronze ranking indicators

#### **Most Purchased Drugs**

-   Ranked by total value (quantity × purchase price)
-   Shows total quantities purchased
-   Identifies popular/high-value medications

#### **Purchase Orders Table**

-   Complete order details with financial information
-   Action buttons for detailed views and receipts
-   Pagination for performance with large datasets

## Export and Print

### Print Functionality

-   **Browser Print**: Uses `window.print()` JavaScript
-   **Print Styles**: Optimized CSS for paper output
-   **Content**: Includes all visible data and metrics

### Export Options (Future Enhancement)

-   **PDF Export**: Formatted reports for sharing
-   **Excel Export**: Data analysis and further processing
-   **CSV Export**: Raw data for external tools

## Performance Considerations

### Query Optimization

-   **Eager Loading**: Prevents N+1 query problems
-   **Indexed Columns**: `TglNota`, `KdSupplier` for fast filtering
-   **Pagination**: Limits memory usage for large datasets

### Caching Strategy (Recommended)

```php
// Cache expensive calculations for frequently accessed date ranges
Cache::remember("sales_report_{$startDate}_{$endDate}_{$supplierId}", 3600, function() {
    return $this->calculateSalesMetrics($startDate, $endDate, $supplierId);
});
```

### Database Indexing Recommendations

```sql
-- For optimal performance, ensure these indexes exist:
CREATE INDEX idx_pembelian_tglnota ON pembelian(TglNota);
CREATE INDEX idx_pembelian_supplier ON pembelian(KdSupplier);
CREATE INDEX idx_pembelian_detail_combined ON pembelian_detail(Nota, KdObat);
```

## Error Handling

### Common Issues and Solutions

1. **Column Not Found Errors**

    - **Cause**: Database schema mismatch
    - **Solution**: Verify table structure matches model expectations
    - **Prevention**: Use consistent naming conventions

2. **Memory Exhaustion**

    - **Cause**: Loading too many records without pagination
    - **Solution**: Implement proper pagination and chunking
    - **Prevention**: Set reasonable default limits

3. **Timeout Errors**
    - **Cause**: Complex calculations on large datasets
    - **Solution**: Optimize queries and implement caching
    - **Prevention**: Use database aggregation functions

### Debugging Tips

```php
// Enable query logging for debugging
\DB::enableQueryLog();
$result = $this->salesReport($request);
dd(\DB::getQueryLog());
```

## Security Considerations

### Access Control

-   Route protection with authentication middleware
-   Role-based access control for sensitive financial data
-   Input validation and sanitization

### Data Privacy

-   Limit access to financial information based on user roles
-   Audit logging for report access
-   Secure export functionality

## Future Enhancements

### Planned Features

1. **Advanced Charts**: Interactive graphs using Chart.js
2. **Scheduled Reports**: Automated report generation and email delivery
3. **Comparative Analysis**: Year-over-year and month-over-month comparisons
4. **Inventory Integration**: Link purchase data with stock levels
5. **Profit Margin Analysis**: Compare purchase vs selling prices

### API Endpoints (Future)

```php
// RESTful API for mobile apps and integrations
Route::apiResource('reports/sales', SalesReportApiController::class);
```

## Testing

### Unit Tests

```php
// Test calculation logic
public function test_purchase_total_calculation()
{
    $purchase = Purchase::factory()->create(['Diskon' => 1000]);
    $detail = PurchaseDetail::factory()->create([
        'Nota' => $purchase->Nota,
        'Jumlah' => 10
    ]);

    $expectedTotal = (10 * $detail->drug->HargaBeli) - 1000;
    $this->assertEquals($expectedTotal, $purchase->calculated_total);
}
```

### Feature Tests

```php
// Test report access and filtering
public function test_sales_report_filtering()
{
    $response = $this->get('/reports/sales?start_date=2025-07-01&end_date=2025-07-31');
    $response->assertStatus(200);
    $response->assertViewHas(['purchases', 'totalAmount', 'topSuppliers']);
}
```

---

**Created**: July 29, 2025  
**Version**: 1.0.0  
**Author**: Development Team  
**Status**: Active Development

> 💡 **Note**: This documentation reflects the current implementation as of July 2025. Updates will be made as new features are added.

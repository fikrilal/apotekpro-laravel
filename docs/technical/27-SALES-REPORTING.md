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

The sales reporting system is accessible through multiple navigation paths within the ApotekPro dashboard.

#### **Navigation Methods**

**Primary Navigation:**

1. **Dashboard Menu**: Click "Dashboard" → Navigate to "Reports" section → Select "Sales Report"
2. **Direct URL Access**: Navigate to `http://your-domain/reports/sales`
3. **Breadcrumb Navigation**: Use breadcrumb trail for quick access from related pages

**Access Requirements:**

-   **Authentication**: User must be logged into the system
-   **Authorization**: Admin or Manager role permissions required
-   **Session Validation**: Active session with appropriate privileges
-   **Route Protection**: Middleware ensures secure access to financial data

#### **User Interface Overview**

**Page Layout Structure:**

```
┌─────────────────────────────────────────────┐
│ Header: Title + Breadcrumbs + Action Buttons │
├─────────────────────────────────────────────┤
│ Filter Panel: Date Range + Supplier Selection│
├─────────────────────────────────────────────┤
│ Metrics Row: 4 Key Performance Indicator Cards│
├─────────────────────────────────────────────┤
│ Analytics: Top Suppliers + Most Purchased Drugs│
├─────────────────────────────────────────────┤
│ Data Table: Detailed Purchase Orders + Pagination│
└─────────────────────────────────────────────┘
```

**Action Buttons Available:**

-   **Export Button**: Download report data (future enhancement)
-   **Print Button**: Browser-based printing with optimized layout
-   **Filter Button**: Apply selected date and supplier filters
-   **View Details**: Individual purchase order examination
-   **View Receipt**: Generate formatted receipt for specific orders

### Filtering Data

The sales report provides flexible filtering options to customize the analysis scope and focus on specific data segments.

#### **Date Range Filtering**

**Configuration Options:**

-   **Start Date**: Beginning of the analysis period
-   **End Date**: End of the analysis period
-   **Default Range**: Current month (first day to current date)
-   **Validation**: Automatic validation ensures start date ≤ end date
-   **Date Picker**: HTML5 date input with calendar widget

**Implementation Details:**

```php
// Date range validation in controller
if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
    return back()->with('error', 'Start date cannot be after end date.');
}
```

**Business Use Cases:**

-   **Monthly Reports**: Standard monthly performance analysis
-   **Quarterly Reviews**: 3-month period comparisons
-   **Custom Periods**: Special event or seasonal analysis
-   **Year-over-Year**: Compare same periods across different years

#### **Supplier Filtering**

**Filter Options:**

-   **All Suppliers**: Comprehensive view across all supplier relationships
-   **Specific Supplier**: Focus on individual supplier performance
-   **Dynamic Dropdown**: Populated from active supplier database records
-   **Real-time Updates**: Filter results update immediately upon selection

**Dropdown Implementation:**

```html
<select class="form-select" id="supplier_id" name="supplier_id">
    <option value="">All Suppliers</option>
    @foreach($suppliers as $supplier)
        <option value="{{ $supplier->KdSupplier }}"
                {{ $supplierId == $supplier->KdSupplier ? 'selected' : '' }}>
            {{ $supplier->NmSupplier }}
        </option>
    @endforeach
</select>
```

**Business Applications:**

-   **Supplier Performance**: Evaluate individual supplier relationships
-   **Contract Analysis**: Review specific supplier agreement performance
-   **Cost Comparison**: Compare costs between different suppliers
-   **Relationship Management**: Monitor supplier-specific trends

#### **Filter Application Process**

**User Workflow:**

1. **Select Date Range**: Choose start and end dates using date pickers
2. **Choose Supplier**: Select from dropdown (optional - defaults to "All")
3. **Apply Filters**: Click "Filter" button to execute query
4. **Review Results**: Dashboard updates with filtered data and metrics

**Technical Process:**

1. **Form Submission**: GET request with filter parameters
2. **Validation**: Server-side validation of date ranges and supplier codes
3. **Query Execution**: Database queries with WHERE clauses applied
4. **Data Processing**: Calculations performed on filtered dataset
5. **View Rendering**: Updated dashboard with new metrics and tables

### Interpreting Results

The sales report dashboard provides multiple layers of analytics to help understand purchase patterns and performance metrics.

#### **Metrics Cards Overview**

**Total Purchases Card:**

-   **Purpose**: Shows count of purchase orders in selected period
-   **Calculation**: `COUNT(*)` from filtered purchase orders
-   **Icon**: Shopping cart with primary blue color
-   **Use Case**: Track order frequency and activity levels

**Total Amount Card:**

-   **Purpose**: Sum of all purchases minus discounts
-   **Calculation**: `Σ(Jumlah × HargaBeli) - Diskon`
-   **Icon**: Dollar sign with success green color
-   **Format**: Indonesian Rupiah with proper thousand separators
-   **Use Case**: Monitor total spending and budget tracking

**Average Order Value Card:**

-   **Purpose**: Mean purchase order value for efficiency tracking
-   **Calculation**: `Total Amount ÷ Total Purchases`
-   **Icon**: Chart bar with info blue color
-   **Use Case**: Analyze order size trends and purchasing efficiency

**Date Range Card:**

-   **Purpose**: Visual confirmation of selected reporting period
-   **Display**: Number of days and formatted date range
-   **Icon**: Calendar with warning orange color
-   **Use Case**: Ensure correct time period selection

#### **Analytics Widgets Details**

**Top Suppliers Ranking:**

-   **Ranking Method**: Ordered by order count (frequency of purchases)
-   **Display Elements**:
    -   Supplier name with rank badge (gold/silver/bronze)
    -   Total number of orders placed
    -   Total spending amount in Indonesian Rupiah
-   **Visual Indicators**: Color-coded ranking badges with gradient effects
-   **Business Value**: Identify most reliable and valuable supplier relationships

**Most Purchased Drugs Analysis:**

-   **Ranking Method**: Ordered by total value (quantity × purchase price)
-   **Display Elements**:
    -   Drug name (`NmObat`) with rank indicator
    -   Total quantity purchased across all orders
    -   Total value calculated from purchase prices
-   **Business Value**: Identify high-demand medications and inventory priorities

#### **Purchase Orders Table**

The detailed purchase orders table provides comprehensive order information with the following features:

**Column Structure:**

-   **Order #**: Purchase receipt number (`Nota`) with formatted date display
-   **Date**: Transaction date (`TglNota`) with day-of-week information
-   **Supplier**: Supplier name with truck icon indicator
-   **Items**: Item count badge showing number of drugs purchased
-   **Total Amount**: Calculated total with proper Indonesian currency formatting
-   **Status**: Order completion status (typically "Completed")
-   **Actions**: View details and receipt generation buttons

**Table Features:**

-   **Responsive Design**: Adapts to different screen sizes
-   **Hover Effects**: Row highlighting for better user interaction
-   **Pagination**: Efficient handling of large datasets with page controls
-   **Search Integration**: Quick filtering within table data
-   **Sort Capabilities**: Column-based sorting for better data organization

**Financial Calculation Logic:**

```php
// Total calculation per order
$subtotal = $purchase->purchaseDetails->sum(function($detail) {
    return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
});
$total = $subtotal - ($purchase->Diskon ?? 0);
```

**Action Buttons:**

-   **View Details** (`fas fa-eye`): Navigate to detailed purchase view
-   **View Receipt** (`fas fa-receipt`): Generate printable receipt
-   **Responsive Button Groups**: Compact display on mobile devices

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

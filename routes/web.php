<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DrugController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\Customer\CatalogController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes (homepage with role-based redirect)
Route::get('/', function() {
    if (Auth::check()) {
        $user = Auth::user();
        switch ($user->role) {
            case 'admin':
            case 'pharmacist':
                return redirect()->route('dashboard');
            case 'customer':
                return redirect()->route('customer.dashboard');
            default:
                return redirect()->route('customer.catalog.index');
        }
    }
    // If not logged in, go to login page
    return redirect()->route('login');
});

// Admin routes - protected by auth and role-based redirect middleware
Route::middleware(['auth', 'role.redirect'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
    Route::get('/health', [DashboardController::class, 'health'])->name('health');

    // Admin-Only Routes
    Route::middleware('admin')->group(function () {
        // Supplier Routes (Admin Only)
        Route::resource('suppliers', SupplierController::class);

        // Customer Routes (Admin Only)
        Route::resource('customers', CustomerController::class);
    });

    // Drug Routes (Available to Admin and Pharmacist)
    Route::resource('drugs', DrugController::class);
    Route::get('/drugs-search', [DrugController::class, 'search'])->name('drugs.search');
    Route::get('/drugs-low-stock', [DrugController::class, 'lowStock'])->name('drugs.low-stock');
    Route::get('/drugs-expired', [DrugController::class, 'expired'])->name('drugs.expired');

    // Sales Routes (Available to Admin and Pharmacist)
    Route::group(['prefix' => 'sales'], function () {
        Route::get('/', function () { 
            return redirect()->route('dashboard')->with('info', 'Sales module coming soon - accessible to Admin and Pharmacist'); 
        })->name('sales.index');
        Route::get('/create', function () { 
            return redirect()->route('dashboard')->with('info', 'New Sale transaction coming soon'); 
        })->name('sales.create');
    });

    // Purchase Routes
    Route::resource('purchases', PurchaseController::class);
    Route::get('/purchases/{id}/receipt', [PurchaseController::class, 'receipt'])->name('purchases.receipt');
    Route::get('/purchases-search-drugs', [PurchaseController::class, 'searchDrugs'])->name('purchases.search-drugs');
    Route::get('/purchases-statistics', [PurchaseController::class, 'statistics'])->name('purchases.statistics');

    // Future routes for sales and purchases (placeholder for now)
    Route::group(['prefix' => 'sales'], function () {
        Route::get('/', function () { 
            return redirect()->route('dashboard')->with('info', 'Sales module coming soon'); 
        })->name('sales.index');
        Route::get('/create', function () { 
            return redirect()->route('dashboard')->with('info', 'Sales module coming soon'); 
        })->name('sales.create');
    });

    // Purchase routes are already defined above with Route::resource('purchases', PurchaseController::class)
    // No need for placeholder routes

    Route::group(['prefix' => 'reports'], function () {
        Route::get('/sales', [App\Http\Controllers\ReportController::class, 'salesReport'])->name('reports.sales');
        Route::get('/sales/export', [App\Http\Controllers\ReportController::class, 'exportSalesReport'])->name('reports.sales.export');
        Route::get('/inventory', [App\Http\Controllers\ReportController::class, 'inventoryReport'])->name('reports.inventory');
        Route::get('/financial', [App\Http\Controllers\ReportController::class, 'financialReport'])->name('reports.financial');
    });
});

// Customer Routes (Public and Authenticated)
Route::group(['prefix' => 'catalog', 'as' => 'customer.catalog.'], function () {
    Route::get('/', [CatalogController::class, 'index'])->name('index');
    Route::get('/{id}', [CatalogController::class, 'show'])->name('show');
});

// Customer Cart and Order Routes (Require Authentication and Customer Role)
Route::middleware(['auth'])->group(function () {
    // Customer Dashboard - Only for customers
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');
    
    // Shopping Cart Routes - Only for customers
    Route::group(['prefix' => 'cart', 'as' => 'customer.cart.'], function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add', [CartController::class, 'add'])->name('add');
        Route::put('/{id}', [CartController::class, 'update'])->name('update');
        Route::delete('/{id}', [CartController::class, 'remove'])->name('remove');
        Route::delete('/', [CartController::class, 'clear'])->name('clear');
        Route::get('/count', [CartController::class, 'count'])->name('count');
    });
    
    // Order Routes - Only for customers
    Route::group(['prefix' => 'orders', 'as' => 'customer.orders.'], function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [OrderController::class, 'store'])->name('store');
        Route::get('/{orderNumber}', [OrderController::class, 'show'])->name('show');
    });
});

// Authentication routes (Laravel Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

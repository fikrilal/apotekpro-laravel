<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DrugController;
use Illuminate\Support\Facades\Route;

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

// Public routes
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Dashboard Routes (will be protected by auth later)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
Route::get('/health', [DashboardController::class, 'health'])->name('health');

// Supplier Routes
Route::resource('suppliers', SupplierController::class);

// Customer Routes
Route::resource('customers', CustomerController::class);

// Drug Routes
Route::resource('drugs', DrugController::class);
Route::get('/drugs-search', [DrugController::class, 'search'])->name('drugs.search');
Route::get('/drugs-low-stock', [DrugController::class, 'lowStock'])->name('drugs.low-stock');
Route::get('/drugs-expired', [DrugController::class, 'expired'])->name('drugs.expired');

// Future routes for sales and purchases (placeholder for now)
Route::group(['prefix' => 'sales'], function () {
    Route::get('/', function () { 
        return redirect()->route('dashboard')->with('info', 'Sales module coming soon'); 
    })->name('sales.index');
    Route::get('/create', function () { 
        return redirect()->route('dashboard')->with('info', 'Sales module coming soon'); 
    })->name('sales.create');
});

Route::group(['prefix' => 'purchases'], function () {
    Route::get('/', function () { 
        return redirect()->route('dashboard')->with('info', 'Purchase module coming soon'); 
    })->name('purchases.index');
    Route::get('/create', function () { 
        return redirect()->route('dashboard')->with('info', 'Purchase module coming soon'); 
    })->name('purchases.create');
});

Route::group(['prefix' => 'reports'], function () {
    Route::get('/sales', function () { 
        return redirect()->route('dashboard')->with('info', 'Reports module coming soon'); 
    })->name('reports.sales');
    Route::get('/inventory', function () { 
        return redirect()->route('dashboard')->with('info', 'Reports module coming soon'); 
    })->name('reports.inventory');
});

// Authentication routes (Laravel Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

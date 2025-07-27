# 🎨 Frontend Setup - ApotekPro

## 📋 Overview

This document covers the frontend setup including Bootstrap 5 integration, AdminLTE template installation, and asset compilation configuration for ApotekPro.

## 🎯 Prerequisites

-   Completed [Laravel Installation](./02-LARAVEL-INSTALLATION.md)
-   Node.js and npm installed
-   Laravel development server running

## 📦 Frontend Dependencies Installation

### 1. Install Bootstrap and Related Packages

```powershell
# Install Bootstrap 5 and dependencies
npm install bootstrap@5.3.2 @popperjs/core

# Install additional UI utilities
npm install @fortawesome/fontawesome-free
npm install admin-lte@3.2.0

# Install Sass for styling
npm install sass
```

**Package Explanations**:

-   `bootstrap@5.3.2`: Latest Bootstrap 5 framework
-   `@popperjs/core`: Required for Bootstrap tooltips and popovers
-   `@fortawesome/fontawesome-free`: Font Awesome icons
-   `admin-lte@3.2.0`: AdminLTE admin dashboard template
-   `sass`: CSS preprocessor for better styling

### 2. Verify Package Installation

```powershell
# Check installed packages
npm list --depth=0
```

**Expected Output**:

```
├── @fortawesome/fontawesome-free@6.4.2
├── @popperjs/core@2.11.8
├── admin-lte@3.2.0
├── bootstrap@5.3.2
├── sass@1.69.5
```

## 🏗️ AdminLTE Template Integration

### 1. Copy AdminLTE Assets

AdminLTE provides a complete admin dashboard template. We need to integrate it properly:

```powershell
# Create directories for AdminLTE assets
mkdir resources\adminlte
mkdir resources\adminlte\css
mkdir resources\adminlte\js
mkdir resources\adminlte\img
```

### 2. Configure Vite for AdminLTE

Update `vite.config.js`:

```javascript
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/css/adminlte.css",
                "resources/js/adminlte.js",
            ],
            refresh: true,
        }),
    ],
});
```

### 3. Create AdminLTE Stylesheets

Create `resources/css/adminlte.css`:

```css
/* AdminLTE + Bootstrap Integration */
@import "bootstrap/scss/bootstrap";
@import "admin-lte/dist/css/adminlte.min.css";
@import "@fortawesome/fontawesome-free/css/all.min.css";

/* Custom ApotekPro Styles */
.brand-link {
    border-bottom: 1px solid #4f5962;
}

.brand-link .brand-image {
    margin-top: -3px;
    margin-left: 5px;
    opacity: 0.8;
}

.sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
    background-color: #007bff;
    color: #fff;
}

/* Custom ApotekPro Color Scheme */
.main-header.navbar {
    background-color: #17a2b8 !important;
}

.main-sidebar.sidebar-dark-primary {
    background-color: #343a40;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .content-wrapper {
        margin-left: 0;
    }
}
```

### 4. Create AdminLTE JavaScript

Create `resources/js/adminlte.js`:

```javascript
// Bootstrap and dependencies
import "bootstrap";

// AdminLTE
import "admin-lte";

// Font Awesome (icons)
import "@fortawesome/fontawesome-free/js/all.min.js";

// Custom ApotekPro JavaScript
document.addEventListener("DOMContentLoaded", function () {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="popover"]')
    );
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    console.log("ApotekPro AdminLTE initialized successfully!");
});
```

## 🎨 Blade Layout Templates

### 1. Create Master AdminLTE Layout

Create `resources/views/layouts/adminlte.blade.php`:

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ApotekPro') }} - @yield('title', 'Dashboard')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- AdminLTE + Bootstrap CSS -->
    @vite(['resources/css/adminlte.css'])
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        @include('layouts.partials.navbar')

        <!-- Main Sidebar Container -->
        @include('layouts.partials.sidebar')

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                @yield('breadcrumb')
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>

        <!-- Footer -->
        @include('layouts.partials.footer')

        <!-- Control Sidebar -->
        @include('layouts.partials.control-sidebar')
    </div>

    <!-- AdminLTE + Bootstrap JS -->
    @vite(['resources/js/adminlte.js'])

    <!-- Custom Page Scripts -->
    @stack('scripts')
</body>
</html>
```

### 2. Create Navbar Partial

Create `resources/views/layouts/partials/navbar.blade.php`:

```blade
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <!-- User Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">User Menu</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-user mr-2"></i> Profile
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-cog mr-2"></i> Settings
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>
```

### 3. Create Sidebar Partial

Create `resources/views/layouts/partials/sidebar.blade.php`:

```blade
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('images/logo.png') }}" alt="ApotekPro Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">ApotekPro</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('images/user-avatar.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name ?? 'Guest User' }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Supplier Management -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>
                            Supplier
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('suppliers.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>List Supplier</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('suppliers.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Add Supplier</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Customer Management -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Customer
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('customers.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>List Customer</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('customers.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Add Customer</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Drug/Medicine Management -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-pills"></i>
                        <p>
                            Medicine
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('drugs.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>List Medicine</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('drugs.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Add Medicine</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Sales Management -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cash-register"></i>
                        <p>
                            Sales
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('sales.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sales History</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('sales.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>New Sale</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Purchase Management -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Purchase
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('purchases.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Purchase History</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('purchases.create') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>New Purchase</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Reports -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>
                            Reports
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('reports.sales') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sales Report</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.inventory') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Inventory Report</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
```

## 🔧 Asset Compilation

### 1. Compile Frontend Assets

```powershell
# Install dependencies
npm install

# Compile assets for development
npm run dev

# Watch for changes during development
npm run dev -- --watch
```

**Expected Output**:

```
> dev
> vite

  VITE v4.4.9  ready in 289 ms

  ➜  Local:   http://localhost:5173/
  ➜  Network: use --host to expose
  ➜  press h to show help

  Laravel v10.3.3 running at http://localhost:8001
```

### 2. Build for Production

```powershell
# Build optimized assets for production
npm run build
```

### 3. Verify Asset Compilation

Check that these files are generated:

-   `public/build/assets/adminlte-[hash].css`
-   `public/build/assets/adminlte-[hash].js`
-   `public/build/manifest.json`

## 🎨 Create Dashboard View

Create `resources/views/dashboard.blade.php`:

```blade
@extends('layouts.adminlte')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    <!-- Info boxes -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-pills"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Medicines</span>
                    <span class="info-box-number">
                        {{ \App\Models\Drug::count() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Customers</span>
                    <span class="info-box-number">{{ \App\Models\Customer::count() }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-truck"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Suppliers</span>
                    <span class="info-box-number">{{ \App\Models\Supplier::count() }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-cash-register"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Sales</span>
                    <span class="info-box-number">
                        {{ \App\Models\Sale::whereDate('created_at', today())->count() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Welcome to ApotekPro
                    </h3>
                </div>
                <div class="card-body">
                    <p>Welcome to ApotekPro - Your comprehensive pharmacy management solution.</p>
                    <p>This dashboard provides an overview of your pharmacy operations including:</p>
                    <ul>
                        <li><strong>Medicine Inventory</strong> - Track your drug stock and manage expiry dates</li>
                        <li><strong>Customer Management</strong> - Maintain customer records and purchase history</li>
                        <li><strong>Supplier Relations</strong> - Manage supplier information and purchase orders</li>
                        <li><strong>Sales Tracking</strong> - Monitor daily sales and revenue</li>
                    </ul>
                    <p>Use the sidebar navigation to access different modules of the system.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
```

## 🌐 Update Routes

Update `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Temporary routes for sidebar navigation (will be implemented later)
Route::group(['prefix' => 'suppliers'], function () {
    Route::get('/', function () { return view('dashboard'); })->name('suppliers.index');
    Route::get('/create', function () { return view('dashboard'); })->name('suppliers.create');
});

Route::group(['prefix' => 'customers'], function () {
    Route::get('/', function () { return view('dashboard'); })->name('customers.index');
    Route::get('/create', function () { return view('dashboard'); })->name('customers.create');
});

Route::group(['prefix' => 'drugs'], function () {
    Route::get('/', function () { return view('dashboard'); })->name('drugs.index');
    Route::get('/create', function () { return view('dashboard'); })->name('drugs.create');
});

Route::group(['prefix' => 'sales'], function () {
    Route::get('/', function () { return view('dashboard'); })->name('sales.index');
    Route::get('/create', function () { return view('dashboard'); })->name('sales.create');
});

Route::group(['prefix' => 'purchases'], function () {
    Route::get('/', function () { return view('dashboard'); })->name('purchases.index');
    Route::get('/create', function () { return view('dashboard'); })->name('purchases.create');
});

Route::group(['prefix' => 'reports'], function () {
    Route::get('/sales', function () { return view('dashboard'); })->name('reports.sales');
    Route::get('/inventory', function () { return view('dashboard'); })->name('reports.inventory');
});
```

## ✅ Testing Frontend Setup

### 1. Start Development Server

```powershell
# Start Laravel server
php artisan serve --port=8001

# In another terminal, start Vite
npm run dev
```

### 2. Verify AdminLTE Integration

Navigate to `http://localhost:8001` and verify:

-   AdminLTE layout loads properly
-   Sidebar navigation works
-   Dashboard statistics display
-   Bootstrap components function
-   Font Awesome icons appear

### 3. Test Responsive Design

Test the interface on different screen sizes:

-   Desktop view (sidebar expanded)
-   Tablet view (sidebar collapsed)
-   Mobile view (sidebar hidden)

## ❌ Common Issues & Solutions

### Issue 1: Vite Assets Not Loading

**Error**: `Failed to load resource: the server responded with a status of 404`

**Solution**:

```powershell
# Clear cache and rebuild
npm run build
php artisan view:clear
```

### Issue 2: AdminLTE Styles Not Applied

**Error**: Layout appears unstyled

**Solution**:
Check `vite.config.js` includes correct CSS files:

```javascript
input: [
    'resources/css/app.css',
    'resources/js/app.js',
    'resources/css/adminlte.css',  // Ensure this is included
    'resources/js/adminlte.js'     // And this
],
```

### Issue 3: Bootstrap JavaScript Not Working

**Error**: Dropdowns, modals not functioning

**Solution**:
Verify Bootstrap and Popper.js are imported in `adminlte.js`:

```javascript
import "bootstrap"; // This should be present
```

## 📊 Frontend Setup Summary

| Component    | Version | Status        |
| ------------ | ------- | ------------- |
| Bootstrap    | 5.3.2   | ✅ Installed  |
| AdminLTE     | 3.2.0   | ✅ Integrated |
| Font Awesome | 6.4.2   | ✅ Working    |
| Sass         | 1.69.5  | ✅ Configured |
| Vite         | Latest  | ✅ Building   |

## ✅ Completion Checklist

-   [x] Bootstrap 5 installed and configured
-   [x] AdminLTE template integrated
-   [x] Font Awesome icons available
-   [x] Vite build system configured
-   [x] AdminLTE layout created
-   [x] Navbar and sidebar implemented
-   [x] Dashboard view created
-   [x] Responsive design tested
-   [x] Asset compilation working
-   [x] Routes configured

## 🔗 Next Steps

After completing frontend setup:

1. Proceed to [Database Design](./07-DATABASE-DESIGN.md)
2. Create [Database Migrations](./08-MIGRATIONS.md)
3. Implement [Models and Relationships](./10-MODEL-RELATIONSHIPS.md)
4. Build [Controllers](./12-CONTROLLERS.md)

---

**Created**: July 27, 2025  
**Status**: ✅ Complete  
**Previous**: [Laravel Installation](./02-LARAVEL-INSTALLATION.md)  
**Next**: [Database Design](./07-DATABASE-DESIGN.md)

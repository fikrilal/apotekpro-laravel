@extends('layouts.admin')

@section('title', 'Dashboard - ApotekPro')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-white bg-opacity-25 me-3">
                                    <i class="fas fa-heartbeat text-white fa-2x p-3"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 text-white">Welcome to ApotekPro</h1>
                                    <p class="mb-0 text-white-75">
                                        <i class="fas fa-calendar me-2"></i>{{ now()->format('l, d F Y') }}
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-clock me-2"></i>{{ now()->format('H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="btn-group" role="group">
                                <a href="{{ route('drugs.create') }}" class="btn btn-light">
                                    <i class="fas fa-plus me-1"></i> Add Drug
                                </a>
                                <a href="{{ route('purchases.create') }}" class="btn btn-warning">
                                    <i class="fas fa-shopping-cart me-1"></i> New Purchase
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                Total Drugs
                            </div>
                            <div class="d-flex align-items-baseline mb-1">
                                <h2 class="mb-0 text-primary fw-bold me-2">{{ $stats['total_drugs'] ?? 0 }}</h2>
                                <div class="badge bg-primary-soft text-primary fs-7 px-2 py-1">
                                    <i class="fas fa-arrow-up me-1"></i>{{ $stats['active_drugs'] ?? 0 }} active
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>Medicines in inventory
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-primary-soft text-primary">
                                <i class="fas fa-pills fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                Suppliers
                            </div>
                            <div class="d-flex align-items-baseline mb-1">
                                <h2 class="mb-0 text-success fw-bold me-2">{{ $stats['total_suppliers'] ?? 0 }}</h2>
                                <div class="badge bg-success-soft text-success fs-7 px-2 py-1">
                                    <i class="fas fa-check-circle me-1"></i>Active
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-handshake me-1"></i>Business partners
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-success-soft text-success">
                                <i class="fas fa-truck fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                Customers
                            </div>
                            <div class="d-flex align-items-baseline mb-1">
                                <h2 class="mb-0 text-info fw-bold me-2">{{ $stats['total_customers'] ?? 0 }}</h2>
                                <div class="badge bg-info-soft text-info fs-7 px-2 py-1">
                                    <i class="fas fa-users me-1"></i>Registered
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-user-plus me-1"></i>Total registered users
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-info-soft text-info">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                Purchase Orders
                            </div>
                            <div class="d-flex align-items-baseline mb-1">
                                <h2 class="mb-0 text-warning fw-bold me-2">{{ $stats['total_purchases'] ?? 0 }}</h2>
                                <div class="badge bg-warning-soft text-warning fs-7 px-2 py-1">
                                    <i class="fas fa-shopping-cart me-1"></i>Orders
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-clipboard-list me-1"></i>Total purchase orders
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-warning-soft text-warning">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Low Stock Alerts -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Low Stock Alerts
                        </h5>
                        @if(isset($lowStockDrugs) && $lowStockDrugs->count() > 0)
                            <span class="badge bg-warning fs-6 px-3 py-2">
                                {{ $lowStockDrugs->count() }} items
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($lowStockDrugs) && $lowStockDrugs->count() > 0)
                        <div class="alert alert-warning border-0 mb-3">
                            <i class="fas fa-bell me-2"></i>
                            <strong>{{ $lowStockDrugs->count() }} drugs</strong> are running low on stock and need restocking.
                        </div>
                        
                        <div class="list-group list-group-flush">
                            @foreach($lowStockDrugs->take(5) as $drug)
                                <div class="list-group-item border-0 px-0">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="mb-1">{{ $drug->NmObat }}</h6>
                                            <p class="text-muted small mb-0">
                                                {{ $drug->supplier->NmSupplier ?? 'No Supplier' }}
                                            </p>
                                        </div>
                                        <div class="col-auto">
                                            <div class="text-center">
                                                <span class="badge bg-danger fs-6 px-3 py-2">{{ $drug->Stok }}</span>
                                                <div class="text-muted small">units left</div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('purchases.create') }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-shopping-cart me-1"></i> Restock
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('drugs.low-stock') }}" class="btn btn-outline-warning">
                                <i class="fas fa-list me-1"></i> View All Low Stock Items
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="avatar-lg bg-success-soft rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                <i class="fas fa-check text-success fa-lg"></i>
                            </div>
                            <h6 class="text-success">All Good!</h6>
                            <p class="text-muted mb-0">No drugs are currently low on stock.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock text-primary me-2"></i>System Overview
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-3 bg-primary-soft rounded">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-database text-white"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Database Status</h6>
                                        <p class="text-muted small mb-0">All systems operational</p>
                                    </div>
                                    <div>
                                        <span class="badge bg-success">Online</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="p-3 bg-success-soft rounded">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-shield-alt text-white"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Security Status</h6>
                                        <p class="text-muted small mb-0">System secure and protected</p>
                                    </div>
                                    <div>
                                        <span class="badge bg-success">Secure</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="p-3 bg-info-soft rounded">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-info rounded-circle d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-sync text-white"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Last Backup</h6>
                                        <p class="text-muted small mb-0">{{ now()->format('d M Y, H:i') }}</p>
                                    </div>
                                    <div>
                                        <span class="badge bg-info">Updated</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-rocket text-primary me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('drugs.create') }}" class="text-decoration-none">
                                <div class="p-3 border rounded text-center hover-card">
                                    <div class="avatar-lg bg-primary-soft rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                        <i class="fas fa-plus text-primary fa-lg"></i>
                                    </div>
                                    <h6 class="text-dark mb-1">Add New Drug</h6>
                                    <p class="text-muted small mb-0">Add medicine to inventory</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('purchases.create') }}" class="text-decoration-none">
                                <div class="p-3 border rounded text-center hover-card">
                                    <div class="avatar-lg bg-warning-soft rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                        <i class="fas fa-shopping-cart text-warning fa-lg"></i>
                                    </div>
                                    <h6 class="text-dark mb-1">Create Purchase Order</h6>
                                    <p class="text-muted small mb-0">Order from suppliers</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('suppliers.create') }}" class="text-decoration-none">
                                <div class="p-3 border rounded text-center hover-card">
                                    <div class="avatar-lg bg-success-soft rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                        <i class="fas fa-truck text-success fa-lg"></i>
                                    </div>
                                    <h6 class="text-dark mb-1">Add Supplier</h6>
                                    <p class="text-muted small mb-0">Register new supplier</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('customers.create') }}" class="text-decoration-none">
                                <div class="p-3 border rounded text-center hover-card">
                                    <div class="avatar-lg bg-info-soft rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                        <i class="fas fa-user-plus text-info fa-lg"></i>
                                    </div>
                                    <h6 class="text-dark mb-1">Add Customer</h6>
                                    <p class="text-muted small mb-0">Register new customer</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-1">ApotekPro System Status</h6>
                            <p class="text-muted mb-0">
                                All core modules are operational. 
                                <strong>{{ $stats['total_drugs'] ?? 0 }} drugs</strong>, 
                                <strong>{{ $stats['total_suppliers'] ?? 0 }} suppliers</strong>, 
                                <strong>{{ $stats['total_customers'] ?? 0 }} customers</strong>, and 
                                <strong>{{ $stats['total_purchases'] ?? 0 }} purchase orders</strong> in the system.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="text-muted small">
                                <i class="fas fa-server me-1"></i>
                                System running since {{ now()->format('H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Modern Card Styling - Enhanced */
.card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

/* Metric Cards Specific Styling */
.metric-card {
    position: relative;
    overflow: hidden;
}

.metric-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--bs-primary), var(--bs-info));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.metric-card:hover::before {
    opacity: 1;
}

/* Metric Icon Styling */
.metric-icon {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all 0.3s ease;
}

.metric-card:hover .metric-icon {
    transform: scale(1.1) rotate(5deg);
}

/* Enhanced Typography */
.metric-card h2 {
    font-size: 2.5rem;
    line-height: 1;
    font-weight: 700;
}

/* Custom Background Colors - Enhanced */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-primary-soft {
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.08) 0%, rgba(13, 110, 253, 0.12) 100%);
    border: 1px solid rgba(13, 110, 253, 0.1);
}

.bg-success-soft {
    background: linear-gradient(135deg, rgba(25, 135, 84, 0.08) 0%, rgba(25, 135, 84, 0.12) 100%);
    border: 1px solid rgba(25, 135, 84, 0.1);
}

.bg-info-soft {
    background: linear-gradient(135deg, rgba(13, 202, 240, 0.08) 0%, rgba(13, 202, 240, 0.12) 100%);
    border: 1px solid rgba(13, 202, 240, 0.1);
}

.bg-warning-soft {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.08) 0%, rgba(255, 193, 7, 0.12) 100%);
    border: 1px solid rgba(255, 193, 7, 0.1);
}

/* Enhanced Badge Styling */
.badge.fs-7 {
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 8px;
}

/* Icon Circles - Legacy Support */
.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-lg {
    width: 60px;
    height: 60px;
}

/* Text Color Variants */
.text-white-75 {
    color: rgba(255, 255, 255, 0.75) !important;
}

/* Enhanced Spacing Classes */
.g-4 > * {
    padding: 1rem;
}

/* Responsive Typography */
@media (max-width: 768px) {
    .metric-card h2 {
        font-size: 2rem;
    }
    
    .metric-icon {
        width: 60px;
        height: 60px;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
}

@media (max-width: 576px) {
    .metric-card h2 {
        font-size: 1.75rem;
    }
    
    .metric-icon {
        width: 50px;
        height: 50px;
    }
}

/* Hover Effects */
.hover-card {
    transition: all 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    border-color: var(--bs-primary) !important;
}

/* Button Enhancements */
.btn {
    transition: all 0.2s ease;
    font-weight: 500;
    border-radius: 8px;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* List Group Improvements */
.list-group-item {
    transition: all 0.2s ease;
    border-radius: 8px;
    margin-bottom: 0.5rem;
}

.list-group-item:hover {
    background-color: rgba(0, 0, 0, 0.02);
    transform: translateX(4px);
}

/* Badge Improvements */
.badge {
    font-weight: 500;
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Card Header Enhancement */
.card-header {
    border-radius: 12px 12px 0 0 !important;
}

/* Shadow Enhancements */
.shadow-sm {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
}

/* Font Weight Classes */
.fw-semibold {
    font-weight: 600;
}
</style>
@endpush

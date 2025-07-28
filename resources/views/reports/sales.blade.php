@extends('layouts.admin')

@section('title', 'Sales Report - ApotekPro')
@section('page-title', 'Sales Report')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item">Reports</li>
    <li class="breadcrumb-item active">Sales Report</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-white bg-opacity-25 me-3">
                                    <i class="fas fa-chart-line text-white fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 text-white">Sales Report</h1>
                                    <p class="mb-0 text-white-75">
                                        Comprehensive purchase analytics and insights
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="btn-group" role="group">
                                <a href="{{ route('reports.sales.export') }}" class="btn btn-light">
                                    <i class="fas fa-download me-1"></i> Export
                                </a>
                                <button type="button" class="btn btn-warning" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i> Print
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-filter text-primary me-2"></i>Report Filters
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.sales') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="{{ $startDate }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="{{ $endDate }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select class="form-select" id="supplier_id" name="supplier_id">
                                <option value="">All Suppliers</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->KdSupplier }}" 
                                            {{ $supplierId == $supplier->KdSupplier ? 'selected' : '' }}>
                                        {{ $supplier->NmSupplier }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 mb-3">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem;">
                                Total Purchases
                            </div>
                            <h2 class="mb-0 text-primary fw-bold">{{ number_format($totalPurchases) }}</h2>
                            <small class="text-muted">
                                <i class="fas fa-shopping-cart me-1"></i>Purchase orders
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-primary-soft text-primary">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 mb-3">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem;">
                                Total Amount
                            </div>
                            <h2 class="mb-0 text-success fw-bold">Rp {{ number_format($totalAmount, 0, ',', '.') }}</h2>
                            <small class="text-muted">
                                <i class="fas fa-dollar-sign me-1"></i>Revenue generated
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-success-soft text-success">
                                <i class="fas fa-dollar-sign fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 mb-3">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem;">
                                Average Order
                            </div>
                            <h2 class="mb-0 text-info fw-bold">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</h2>
                            <small class="text-muted">
                                <i class="fas fa-chart-bar me-1"></i>Per order value
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-info-soft text-info">
                                <i class="fas fa-chart-bar fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 mb-3">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.75rem;">
                                Date Range
                            </div>
                            <h6 class="mb-0 text-warning fw-bold">{{ \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1 }} Days</h6>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($startDate)->format('M d') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                            </small>
                        </div>
                        <div class="ms-3">
                            <div class="metric-icon bg-warning-soft text-warning">
                                <i class="fas fa-calendar fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Row -->
    <div class="row mb-4">
        <!-- Top Suppliers -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy text-success me-2"></i>Top Suppliers by Volume
                    </h5>
                </div>
                <div class="card-body">
                    @if($topSuppliers->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topSuppliers as $index => $supplier)
                                <div class="list-group-item border-0 px-0">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <div class="rank-badge rank-{{ $index + 1 }}">
                                                {{ $index + 1 }}
                                            </div>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-1">{{ $supplier->supplier->NmSupplier }}</h6>
                                            <p class="text-muted small mb-0">
                                                {{ $supplier->order_count }} orders
                                            </p>
                                        </div>
                                        <div class="col-auto">
                                            <div class="text-end">
                                                <div class="fw-semibold text-success">
                                                    Rp {{ number_format($supplier->total_spent, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-bar text-muted fa-2x"></i>
                            <p class="text-muted mt-2">No supplier data for this period</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Drugs -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-pills text-primary me-2"></i>Most Purchased Drugs
                    </h5>
                </div>
                <div class="card-body">
                    @if($topDrugs->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topDrugs as $index => $drug)
                                <div class="list-group-item border-0 px-0">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <div class="rank-badge rank-{{ $index + 1 }}">
                                                {{ $index + 1 }}
                                            </div>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-1">{{ $drug->NmObat }}</h6>
                                            <p class="text-muted small mb-0">
                                                {{ number_format($drug->total_quantity) }} units
                                            </p>
                                        </div>
                                        <div class="col-auto">
                                            <div class="text-end">
                                                <div class="fw-semibold text-primary">
                                                    Rp {{ number_format($drug->total_value, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-pills text-muted fa-2x"></i>
                            <p class="text-muted mt-2">No drug data for this period</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list text-info me-2"></i>Purchase Orders
                        </h5>
                        @if($purchases->count() > 0)
                            <span class="badge bg-info fs-6 px-3 py-2">
                                {{ $purchases->total() }} orders
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="card-body">
                    @if($purchases->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Supplier</th>
                                        <th>Items</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchases as $purchase)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold text-primary">#{{ $purchase->Nota }}</div>
                                                <div class="text-muted small">{{ \Carbon\Carbon::parse($purchase->TglNota)->format('M d, Y') }}</div>
                                            </td>
                                            <td>
                                                <div>{{ \Carbon\Carbon::parse($purchase->TglNota)->format('d M Y') }}</div>
                                                <div class="text-muted small">{{ \Carbon\Carbon::parse($purchase->TglNota)->format('l') }}</div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-truck text-muted me-2"></i>
                                                    <span>{{ $purchase->supplier->NmSupplier ?? 'Unknown' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $purchase->purchaseDetails->count() }} items</span>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">
                                                    @php
                                                        $subtotal = $purchase->purchaseDetails->sum(function($detail) {
                                                            return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
                                                        });
                                                        $total = $subtotal - ($purchase->Diskon ?? 0);
                                                    @endphp
                                                    Rp {{ number_format($total, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Completed</span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('purchases.show', $purchase->Nota) }}" 
                                                       class="btn btn-outline-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('purchases.receipt', $purchase->Nota) }}" 
                                                       class="btn btn-outline-primary" title="View Receipt">
                                                        <i class="fas fa-receipt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $purchases->firstItem() }} to {{ $purchases->lastItem() }} of {{ $purchases->total() }} purchase orders
                            </div>
                            <div>
                                {{ $purchases->appends(request()->query())->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle bg-info-soft mx-auto mb-4" style="width: 100px; height: 100px;">
                                <i class="fas fa-chart-line text-info fa-3x"></i>
                            </div>
                            <h4 class="text-info mb-3">No Data Found</h4>
                            <p class="text-muted mb-4">
                                No purchase orders found for the selected date range and filters.<br>
                                Try adjusting your filter criteria.
                            </p>
                            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Create Purchase Order
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Sales Report Specific Styling */
.metric-card {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.metric-card:hover {
    transform: translateY(-2px);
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

.metric-icon {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.metric-card:hover .metric-icon {
    transform: scale(1.1) rotate(5deg);
}

/* Rank Badge */
.rank-badge {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
    font-size: 0.875rem;
}

.rank-1 { background: linear-gradient(135deg, #ffd700, #ffed4e); color: #8b5a00; }
.rank-2 { background: linear-gradient(135deg, #c0c0c0, #e5e5e5); color: #666; }
.rank-3 { background: linear-gradient(135deg, #cd7f32, #daa520); color: white; }
.rank-4, .rank-5 { background: linear-gradient(135deg, #6c757d, #adb5bd); color: white; }

/* Background Colors */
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

/* Icon Circle */
.icon-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Table Enhancements */
.table th {
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
}

.table tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.02);
    transform: translateX(2px);
    transition: all 0.2s ease;
}

/* Text Color Variants */
.text-white-75 {
    color: rgba(255, 255, 255, 0.75) !important;
}

/* Print Styles */
@media print {
    .btn, .card-header, .pagination, .alert {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    body {
        background: white !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});

// Form validation
document.getElementById('start_date').addEventListener('change', function() {
    const endDate = document.getElementById('end_date');
    endDate.min = this.value;
});

document.getElementById('end_date').addEventListener('change', function() {
    const startDate = document.getElementById('start_date');
    startDate.max = this.value;
});
</script>
@endpush

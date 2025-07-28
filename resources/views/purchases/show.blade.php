@extends('layouts.admin')

@section('page-title', 'Purchase Order Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('purchases.index') }}">Purchases</a></li>
    <li class="breadcrumb-item active">{{ $purchase->Nota }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Purchase Order Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-white bg-opacity-25 me-3">
                                    <i class="fas fa-shopping-cart text-white fa-2x p-3"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 text-white">{{ $purchase->Nota }}</h1>
                                    <p class="mb-0 text-white-75">
                                        <i class="fas fa-calendar me-2"></i>{{ $purchase->TglNota->format('d F Y') }}
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-clock me-2"></i>{{ $purchase->TglNota->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="btn-group" role="group">
                                <a href="{{ route('purchases.index') }}" class="btn btn-light">
                                    <i class="fas fa-arrow-left me-1"></i> Back
                                </a>
                                <a href="{{ route('purchases.edit', $purchase->Nota) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="{{ route('purchases.receipt', $purchase->Nota) }}" 
                                   class="btn btn-info" target="_blank">
                                    <i class="fas fa-print me-1"></i> Print
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-2" style="font-size: 0.8rem;">Total Amount</h5>
                            <h3 class="mb-0 text-success">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</h3>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success-soft">
                                <i class="fas fa-money-bill-wave text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-2" style="font-size: 0.8rem;">Items</h5>
                            <h3 class="mb-0 text-primary">{{ $purchase->purchaseDetails->count() }}</h3>
                            <small class="text-muted">Different products</small>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary-soft">
                                <i class="fas fa-pills text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-2" style="font-size: 0.8rem;">Quantity</h5>
                            <h3 class="mb-0 text-info">{{ $purchase->purchaseDetails->sum('Jumlah') }}</h3>
                            <small class="text-muted">Total units</small>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-info-soft">
                                <i class="fas fa-boxes text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-2" style="font-size: 0.8rem;">Status</h5>
                            <h3 class="mb-0">
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i>Completed
                                </span>
                            </h3>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success-soft">
                                <i class="fas fa-check text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Supplier Information Card -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building text-primary me-2"></i>Supplier Details
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Supplier Header -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar-lg bg-primary-soft rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="fas fa-truck text-primary fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $purchase->supplier->NmSupplier }}</h5>
                            <p class="text-muted small mb-0">{{ $purchase->supplier->KdSupplier }}</p>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="border rounded p-3 bg-light">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-map-marker-alt text-muted me-2 mt-1"></i>
                                    <div>
                                        <small class="text-muted d-block">Address</small>
                                        <span>{{ $purchase->supplier->Alamat }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-city text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">City</small>
                                        <span>{{ $purchase->supplier->Kota }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-phone text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Phone</small>
                                        <span>{{ $purchase->supplier->Telpon }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('suppliers.show', $purchase->supplier->KdSupplier) }}" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i> View Supplier Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calculator text-success me-2"></i>Financial Breakdown
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Financial Summary Grid -->
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <h5 class="mb-0">Rp {{ number_format($purchase->purchaseDetails->sum(function($detail) { 
                                        return $detail->Jumlah * $detail->drug->HargaBeli; 
                                    }), 0, ',', '.') }}</h5>
                                </div>
                                <small class="text-muted">Before discounts</small>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Discount</span>
                                    <h5 class="mb-0 text-warning">
                                        @if($purchase->Diskon > 0)
                                            - Rp {{ number_format($purchase->Diskon, 0, ',', '.') }}
                                        @else
                                            Rp 0
                                        @endif
                                    </h5>
                                </div>
                                <small class="text-muted">Applied discount</small>
                            </div>
                        </div>
                    </div>

                    <!-- Total Amount (Prominent) -->
                    <div class="mt-4">
                        <div class="p-4 bg-success bg-opacity-10 border border-success border-opacity-25 rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-success mb-1">Total Amount</h6>
                                    <small class="text-muted">Final purchase amount</small>
                                </div>
                                <div class="text-end">
                                    <h3 class="text-success mb-0 fw-bold">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Timeline -->
                    <div class="mt-4">
                        <h6 class="mb-3">Purchase Timeline</h6>
                        <div class="timeline-item">
                            <div class="d-flex align-items-center">
                                <div class="timeline-marker bg-success"></div>
                                <div class="ms-3">
                                    <h6 class="mb-1">Order Created</h6>
                                    <p class="text-muted small mb-0">{{ $purchase->created_at->format('d F Y, H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchased Items -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-light border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-pills text-success me-2"></i>Purchased Items
                </h5>
                <span class="badge bg-primary fs-6 px-3 py-2">
                    {{ $purchase->purchaseDetails->count() }} items
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 ps-4 py-3">#</th>
                            <th class="border-0 py-3">Product Details</th>
                            <th class="border-0 py-3">Type & Unit</th>
                            <th class="border-0 py-3 text-end">Unit Price</th>
                            <th class="border-0 py-3 text-center">Quantity</th>
                            <th class="border-0 py-3 text-end pe-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchase->purchaseDetails as $index => $detail)
                            <tr class="border-bottom">
                                <td class="ps-4 py-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary-soft rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-pills text-primary"></i>
                                        </div>
                                        <span class="fw-bold">{{ $index + 1 }}</span>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <div>
                                        <h6 class="mb-1">{{ $detail->drug->NmObat }}</h6>
                                        <div class="d-flex align-items-center">
                                            <code class="small bg-light px-2 py-1 rounded me-2">{{ $detail->drug->KdObat }}</code>
                                            @if($detail->drug->Stok <= 10)
                                                <span class="badge bg-warning-soft text-warning">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Low Stock
                                                </span>
                                            @elseif($detail->drug->Stok > 50)
                                                <span class="badge bg-success-soft text-success">
                                                    <i class="fas fa-check-circle me-1"></i>Well Stocked
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <div>
                                        <span class="badge bg-info-soft text-info mb-1">{{ $detail->drug->Jenis }}</span>
                                        <div class="text-muted small">{{ $detail->drug->Satuan }}</div>
                                    </div>
                                </td>
                                <td class="text-end py-4">
                                    <div class="text-muted small">per {{ $detail->drug->Satuan }}</div>
                                    <div class="fw-bold">Rp {{ number_format($detail->drug->HargaBeli, 0, ',', '.') }}</div>
                                </td>
                                <td class="text-center py-4">
                                    <div class="quantity-display">
                                        <span class="badge bg-primary fs-6 px-3 py-2">{{ $detail->Jumlah }}</span>
                                        <div class="text-muted small mt-1">{{ $detail->drug->Satuan }}s</div>
                                    </div>
                                </td>
                                <td class="text-end pe-4 py-4">
                                    <div class="text-muted small">Total</div>
                                    <div class="fw-bold text-success fs-5">
                                        Rp {{ number_format($detail->Jumlah * $detail->drug->HargaBeli, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Purchase Impact & Actions -->
    <div class="row">
        <!-- Purchase Impact Analysis -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line text-info me-2"></i>Purchase Impact Analysis
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Impact Metrics -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-primary-soft rounded">
                                <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="fas fa-layer-group text-white fa-lg"></i>
                                </div>
                                <h4 class="text-primary mb-1">{{ $purchase->purchaseDetails->count() }}</h4>
                                <p class="text-muted mb-0">Different Products</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-info-soft rounded">
                                <div class="avatar-lg bg-info rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="fas fa-boxes text-white fa-lg"></i>
                                </div>
                                <h4 class="text-info mb-1">{{ $purchase->purchaseDetails->sum('Jumlah') }}</h4>
                                <p class="text-muted mb-0">Total Units Added</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-success-soft rounded">
                                <div class="avatar-lg bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="fas fa-check-circle text-white fa-lg"></i>
                                </div>
                                <h4 class="text-success mb-1">{{ $purchase->purchaseDetails->where('drug.Stok', '>', 10)->count() }}</h4>
                                <p class="text-muted mb-0">Well Stocked Items</p>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Status Overview -->
                    <div class="border-top pt-4">
                        <h6 class="mb-3">Stock Status After Purchase</h6>
                        <div class="row g-3">
                            @php
                                $lowStock = $purchase->purchaseDetails->where('drug.Stok', '<=', 10)->count();
                                $mediumStock = $purchase->purchaseDetails->where('drug.Stok', '>', 10)->where('drug.Stok', '<=', 50)->count();
                                $highStock = $purchase->purchaseDetails->where('drug.Stok', '>', 50)->count();
                            @endphp
                            <div class="col-4">
                                <div class="p-2 border rounded text-center">
                                    <div class="text-danger fw-bold">{{ $lowStock }}</div>
                                    <small class="text-muted">Low Stock</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 border rounded text-center">
                                    <div class="text-warning fw-bold">{{ $mediumStock }}</div>
                                    <small class="text-muted">Medium Stock</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 border rounded text-center">
                                    <div class="text-success fw-bold">{{ $highStock }}</div>
                                    <small class="text-muted">High Stock</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tools text-warning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Manage this purchase order efficiently</p>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-3">
                        <a href="{{ route('purchases.edit', $purchase->Nota) }}" 
                           class="btn btn-warning d-flex align-items-center justify-content-center">
                            <i class="fas fa-edit me-2"></i> Edit Purchase Order
                        </a>
                        
                        <a href="{{ route('purchases.receipt', $purchase->Nota) }}" 
                           class="btn btn-info d-flex align-items-center justify-content-center"
                           target="_blank">
                            <i class="fas fa-print me-2"></i> Print Receipt
                        </a>
                        
                        <a href="{{ route('purchases.index') }}" 
                           class="btn btn-outline-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-list me-2"></i> Back to Purchase List
                        </a>
                        
                        <hr class="my-3">
                        
                        <form action="{{ route('purchases.destroy', $purchase->Nota) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this purchase order? This will restore the inventory quantities.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center">
                                <i class="fas fa-trash me-2"></i> Delete Purchase Order
                            </button>
                        </form>
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="mt-4 pt-4 border-top">
                        <div class="text-center text-muted">
                            <small>
                                <i class="fas fa-clock me-1"></i>
                                Last updated {{ $purchase->updated_at->diffForHumans() }}
                            </small>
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
/* Modern Card Styling */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

/* Custom Background Colors */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-primary-soft {
    background-color: rgba(13, 110, 253, 0.1);
}

.bg-success-soft {
    background-color: rgba(25, 135, 84, 0.1);
}

.bg-info-soft {
    background-color: rgba(13, 202, 240, 0.1);
}

.bg-warning-soft {
    background-color: rgba(255, 193, 7, 0.1);
}

/* Icon Circles */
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

/* Timeline Styling */
.timeline-marker {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* Table Enhancements */
.table th {
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.02);
    transform: scale(1.005);
}

/* Badge Improvements */
.badge {
    font-weight: 500;
}

/* Quantity Display */
.quantity-display {
    position: relative;
}

/* Button Enhancements */
.btn {
    transition: all 0.2s ease;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* Text Color Variants */
.text-white-75 {
    color: rgba(255, 255, 255, 0.75) !important;
}

/* Custom Border Utilities */
.border-bottom {
    border-bottom: 1px solid #dee2e6 !important;
}

/* Card Header Improvements */
.card-header {
    font-weight: 600;
}

/* Responsive Improvements */
@media (max-width: 768px) {
    .icon-circle {
        width: 50px;
        height: 50px;
    }
    
    .avatar-lg {
        width: 50px;
        height: 50px;
    }
    
    .table th,
    .table td {
        font-size: 0.85rem;
        padding: 0.5rem 0.25rem;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Print Styles */
@media print {
    .btn, .card-header {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endpush

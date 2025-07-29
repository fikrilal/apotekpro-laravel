@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-user me-2"></i>Welcome, {{ Auth::user()->name }}!</h2>
                <p class="text-muted">Manage your orders and browse our drug catalog</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-bag fa-2x text-primary mb-2"></i>
                <h4 class="card-title">{{ $totalOrders }}</h4>
                <p class="card-text">Total Orders</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-2x text-success mb-2"></i>
                <h4 class="card-title">{{ $cartItemsCount }}</h4>
                <p class="card-text">Items in Cart</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-pills fa-2x text-info mb-2"></i>
                <h4 class="card-title">Browse</h4>
                <p class="card-text">Drug Catalog</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary w-100">
                            <i class="fas fa-pills me-2"></i>Browse Catalog
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('customer.cart.index') }}" class="btn btn-success w-100">
                            <i class="fas fa-shopping-cart me-2"></i>View Cart
                            @if($cartItemsCount > 0)
                                <span class="badge bg-light text-dark ms-1">{{ $cartItemsCount }}</span>
                            @endif
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('customer.orders.index') }}" class="btn btn-info w-100">
                            <i class="fas fa-list me-2"></i>My Orders
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-cog me-2"></i>Profile Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Orders -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Orders</h5>
                <a href="{{ route('customer.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td>{{ $order->Nota }}</td>
                                        <td>{{ $order->TglNota->format('M d, Y') }}</td>
                                        <td>{{ $order->saleDetails->count() }} items</td>
                                        <td>Rp {{ number_format($order->saleDetails->sum(function($detail) { return $detail->Jumlah * $detail->drug->HargaJual; }), 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('customer.orders.show', $order->Nota) }}" 
                                               class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                        <h6>No orders yet</h6>
                        <p class="text-muted">Start shopping to see your orders here.</p>
                        <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary">
                            <i class="fas fa-pills me-1"></i>Browse Catalog
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Featured Products -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-star me-2"></i>Popular Products</h5>
            </div>
            <div class="card-body">
                @if($featuredDrugs->count() > 0)
                    @foreach($featuredDrugs as $drug)
                        <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $drug->NmObat }}</h6>
                                <small class="text-muted">{{ $drug->KdObat }}</small>
                                <div class="text-primary fw-bold">
                                    Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}
                                </div>
                            </div>
                            <div>
                                @if($drug->Stok > 0)
                                    <button class="btn btn-sm btn-primary" 
                                            onclick="addToCart('{{ $drug->KdObat }}')">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    <div class="text-center mt-3">
                        <a href="{{ route('customer.catalog.index') }}" class="btn btn-sm btn-outline-primary">
                            View All Products
                        </a>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-pills fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No featured products available.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-md-3">
        <!-- Filters Sidebar -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('customer.catalog.index') }}" id="filter-form">
                    <!-- Search -->
                    <div class="mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Search drugs...">
                    </div>
                    
                    <!-- Price Range -->
                    <div class="mb-3">
                        <label class="form-label">Price Range</label>
                        <div class="row">
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" 
                                       name="min_price" value="{{ request('min_price') }}" 
                                       placeholder="Min" min="0" step="0.01">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" 
                                       name="max_price" value="{{ request('max_price') }}" 
                                       placeholder="Max" min="0" step="0.01">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sort -->
                    <div class="mb-3">
                        <label for="sort" class="form-label">Sort By</label>
                        <select class="form-select" id="sort" name="sort" onchange="document.getElementById('filter-form').submit();">
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-search me-1"></i>Apply Filters
                    </button>
                    
                    @if(request()->hasAny(['search', 'min_price', 'max_price', 'sort']))
                        <a href="{{ route('customer.catalog.index') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">
                            <i class="fas fa-times me-1"></i>Clear Filters
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-pills me-2"></i>Drug Catalog</h2>
                <p class="text-muted">{{ $drugs->total() }} drugs available</p>
            </div>
        </div>
        
        @if($drugs->count() > 0)
            <!-- Products Grid -->
            <div class="row">
                @foreach($drugs as $drug)
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card product-card h-100">
                            <!-- Drug Image -->
                            @if($drug->img)
                                <img src="{{ asset($drug->img) }}" class="card-img-top" alt="{{ $drug->NmObat }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-pills fa-3x text-muted"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $drug->NmObat }}</h5>
                                <p class="card-text text-muted small">{{ $drug->KdObat }}</p>
                                
                                <!-- Price -->
                                <div class="mb-2">
                                    <span class="h5 text-primary">Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}</span>
                                </div>
                                
                                <!-- Stock Status -->
                                <div class="mb-3">
                                    @if($drug->Stok > 10)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>In Stock ({{ $drug->Stok }})
                                        </span>
                                    @elseif($drug->Stok > 0)
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-exclamation me-1"></i>Low Stock ({{ $drug->Stok }})
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Out of Stock
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="mt-auto">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('customer.catalog.show', $drug->KdObat) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                        
                                        @auth
                                            @if($drug->Stok > 0)
                                                <button type="button" class="btn btn-primary btn-sm btn-add-to-cart" 
                                                        onclick="addToCart('{{ $drug->KdObat }}')">
                                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-secondary btn-sm" disabled>
                                                    <i class="fas fa-times me-1"></i>Out of Stock
                                                </button>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-sign-in-alt me-1"></i>Login to Purchase
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $drugs->appends(request()->query())->links() }}
            </div>
        @else
            <!-- No Products -->
            <div class="text-center py-5">
                <i class="fas fa-pills fa-4x text-muted mb-3"></i>
                <h4>No drugs found</h4>
                <p class="text-muted">Try adjusting your search criteria or filters.</p>
                @if(request()->hasAny(['search', 'min_price', 'max_price']))
                    <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary">
                        <i class="fas fa-refresh me-1"></i>View All Drugs
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        @if($drug->img)
                            <img src="{{ asset($drug->img) }}" alt="{{ $drug->NmObat }}" class="img-fluid rounded mb-3" style="max-height: 300px; object-fit: cover;">
                        @else
                            <i class="fas fa-pills fa-5x text-primary mb-3"></i>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h2>{{ $drug->NmObat }}</h2>
                        <p class="text-muted">{{ $drug->KdObat }}</p>
                        
                        <div class="mb-3">
                            <span class="h4 text-primary">Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- Stock Status -->
                        <div class="mb-3">
                            @if($drug->Stok > 10)
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check me-1"></i>In Stock ({{ $drug->Stok }} available)
                                </span>
                            @elseif($drug->Stok > 0)
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="fas fa-exclamation me-1"></i>Low Stock ({{ $drug->Stok }} left)
                                </span>
                            @else
                                <span class="badge bg-danger fs-6">
                                    <i class="fas fa-times me-1"></i>Out of Stock
                                </span>
                            @endif
                        </div>
                        
                        <!-- Drug Details -->
                        <div class="mb-4">
                            <h5>Product Details</h5>
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-1"><strong>Type:</strong> {{ $drug->Jenis ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Unit:</strong> {{ $drug->Satuan ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p class="mb-1"><strong>Supplier:</strong> {{ $drug->supplier->NmSupplier ?? 'N/A' }}</p>
                                    @if($drug->TanggalKadaluarsa)
                                        <p class="mb-1"><strong>Expires:</strong> {{ \Carbon\Carbon::parse($drug->TanggalKadaluarsa)->format('M d, Y') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Add to Cart Section -->
                        @auth
                            @if($drug->Stok > 0)
                                <div class="mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <label for="quantity" class="form-label">Quantity:</label>
                                            <input type="number" class="form-control" id="quantity" value="1" 
                                                   min="1" max="{{ $drug->Stok }}">
                                        </div>
                                        <div class="col-md-8">
                                            <button type="button" class="btn btn-primary btn-lg" 
                                                    onclick="addToCartWithQuantity()">
                                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    This item is currently out of stock.
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Please <a href="{{ route('login') }}">login</a> to purchase this item.
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Related Products -->
        @if($relatedDrugs->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Related Products</h5>
                </div>
                <div class="card-body">
                    @foreach($relatedDrugs as $relatedDrug)
                        <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <a href="{{ route('customer.catalog.show', $relatedDrug->KdObat) }}" 
                                       class="text-decoration-none">{{ $relatedDrug->NmObat }}</a>
                                </h6>
                                <small class="text-muted">{{ $relatedDrug->KdObat }}</small>
                                <div class="text-primary fw-bold">
                                    Rp {{ number_format($relatedDrug->HargaJual, 0, ',', '.') }}
                                </div>
                            </div>
                            <div>
                                @auth
                                    @if($relatedDrug->Stok > 0)
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="addToCart('{{ $relatedDrug->KdObat }}')">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Back to Catalog -->
        <div class="card mt-3">
            <div class="card-body text-center">
                <a href="{{ route('customer.catalog.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Catalog
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addToCartWithQuantity() {
    const quantity = document.getElementById('quantity').value;
    addToCart('{{ $drug->KdObat }}', parseInt(quantity));
}
</script>
@endpush

@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Checkout</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.orders.store') }}">
                    @csrf
                    
                    <!-- Customer Information -->
                    <h6 class="mb-3">Customer Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">Name</label>
                            <input type="text" class="form-control" value="{{ $customer->NmPelanggan }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                    </div>
                    
                    <!-- Shipping Information -->
                    <h6 class="mb-3">Shipping Information</h6>
                    <div class="mb-3">
                        <label for="alamat_pengiriman" class="form-label">Shipping Address <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat_pengiriman') is-invalid @enderror" 
                                  id="alamat_pengiriman" name="alamat_pengiriman" rows="3" 
                                  placeholder="Enter your complete shipping address..." required>{{ old('alamat_pengiriman', $customer->Alamat) }}</textarea>
                        @error('alamat_pengiriman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Order Notes -->
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Order Notes (Optional)</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                  id="catatan" name="catatan" rows="2" 
                                  placeholder="Any special instructions...">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>Place Order
                        </button>
                        <a href="{{ route('customer.cart.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Cart
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
                <!-- Order Items -->
                @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-semibold">{{ $item->drug->NmObat }}</div>
                            <small class="text-muted">{{ $item->qty }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</small>
                        </div>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                
                <hr>
                
                <!-- Total -->
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping:</span>
                    <span class="text-success">Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="h6">Total:</span>
                    <span class="h6 text-primary">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                </div>
                
                <!-- Payment Info -->
                <div class="alert alert-info mt-3">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Payment will be collected on delivery (COD).
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

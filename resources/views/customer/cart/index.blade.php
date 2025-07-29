@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-shopping-cart me-2"></i>Shopping Cart</h2>
        
        @if($cartItems->count() > 0)
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            @foreach($cartItems as $item)
                                <div class="row align-items-center border-bottom py-3" id="cart-item-{{ $item->id }}">
                                    <div class="col-md-6">
                                        <h6 class="mb-1">{{ $item->drug->NmObat }}</h6>
                                        <small class="text-muted">{{ $item->drug->KdObat }}</small>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-primary fw-bold">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary" type="button" 
                                                    onclick="updateQuantity({{ $item->id }}, {{ $item->qty - 1 }})"
                                                    {{ $item->qty <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="form-control text-center" 
                                                   value="{{ $item->qty }}" min="1" max="{{ $item->drug->Stok }}"
                                                   onchange="updateQuantity({{ $item->id }}, this.value)"
                                                   id="qty-{{ $item->id }}">
                                            <button class="btn btn-outline-secondary" type="button" 
                                                    onclick="updateQuantity({{ $item->id }}, {{ $item->qty + 1 }})"
                                                    {{ $item->qty >= $item->drug->Stok ? 'disabled' : '' }}>
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted">Stock: {{ $item->drug->Stok }}</small>
                                    </div>
                                    <div class="col-md-1">
                                        <span class="fw-bold" id="subtotal-{{ $item->id }}">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-danger btn-sm" 
                                                onclick="removeItem({{ $item->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Items:</span>
                                <span id="total-items">{{ $cartItems->sum('qty') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal:</span>
                                <span id="cart-total" class="fw-bold">
                                    Rp {{ number_format($cartTotal, 0, ',', '.') }}
                                </span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="h6">Total:</span>
                                <span class="h6 text-primary" id="final-total">
                                    Rp {{ number_format($cartTotal, 0, ',', '.') }}
                                </span>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('customer.orders.checkout') }}" class="btn btn-primary">
                                    <i class="fas fa-credit-card me-1"></i>Proceed to Checkout
                                </a>
                                <a href="{{ route('customer.catalog.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h4>Your cart is empty</h4>
                <p class="text-muted">Start shopping to add items to your cart.</p>
                <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary">
                    <i class="fas fa-pills me-1"></i>Browse Catalog
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateQuantity(itemId, newQty) {
    if (newQty < 1) return;
    
    fetch(`/cart/${itemId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ qty: newQty })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the subtotal
            document.getElementById(`subtotal-${itemId}`).textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);
            
            // Update cart total
            document.getElementById('cart-total').textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total);
            document.getElementById('final-total').textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total);
                
            // Update quantity input
            document.getElementById(`qty-${itemId}`).value = newQty;
            
            // Update total items count
            updateTotalItems();
            
            // Update navbar cart count
            updateCartCount();
        } else {
            showAlert('danger', data.message);
            // Reset the quantity input
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An error occurred while updating quantity.');
    });
}

function removeItem(itemId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    fetch(`/cart/${itemId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the item row
            document.getElementById(`cart-item-${itemId}`).remove();
            
            // Update cart total
            document.getElementById('cart-total').textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total);
            document.getElementById('final-total').textContent = 
                'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total);
            
            // Update total items count
            updateTotalItems();
            
            // Update navbar cart count
            updateCartCount();
            
            // Show success message
            showAlert('success', data.message);
            
            // Check if cart is empty
            if (document.querySelectorAll('[id^="cart-item-"]').length === 0) {
                location.reload(); // Reload to show empty cart message
            }
        } else {
            showAlert('danger', 'Failed to remove item from cart.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An error occurred while removing item.');
    });
}

function updateTotalItems() {
    let totalItems = 0;
    document.querySelectorAll('[id^="qty-"]').forEach(input => {
        totalItems += parseInt(input.value) || 0;
    });
    document.getElementById('total-items').textContent = totalItems;
}
</script>
@endpush

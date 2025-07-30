@extends('layouts.customer-app')

@push('styles')
<style>
.quantity-control .qty-input {
    transition: all 0.2s ease;
    font-weight: 600;
}

.quantity-control .qty-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.quantity-control .qty-input.border-success {
    border-color: #198754 !important;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25) !important;
}

.quantity-control button {
    transition: all 0.15s ease;
    min-width: 38px;
}

.quantity-control button:hover:not(:disabled) {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
    transform: translateY(-1px);
}

.quantity-control button:disabled {
    cursor: not-allowed;
    transition: opacity 0.15s ease;
}

.quantity-control button.opacity-50 {
    opacity: 0.5;
}

.quantity-control button.opacity-75 {
    opacity: 0.75;
}

.quantity-control .bg-light {
    background-color: #f8f9fa !important;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse-animation {
    animation: pulse 0.3s ease-in-out;
}
</style>
@endpush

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
                                        <div class="quantity-control" data-item-id="{{ $item->id }}" data-max-stock="{{ $item->drug->Stok }}">
                                            <div class="input-group input-group-sm">
                                                <button class="btn btn-outline-secondary qty-decrease" type="button">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" class="form-control text-center qty-input" 
                                                       value="{{ $item->qty }}" min="1" max="{{ $item->drug->Stok }}"
                                                       id="qty-{{ $item->id }}" data-original-value="{{ $item->qty }}">
                                                <button class="btn btn-outline-secondary qty-increase" type="button">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                            <small class="text-muted">Stock: {{ $item->drug->Stok }}</small>
                                        </div>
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
let isUpdating = {}; // Track which items are being updated

document.addEventListener('DOMContentLoaded', function() {
    initializeQuantityControls();
});

function initializeQuantityControls() {
    document.querySelectorAll('.quantity-control').forEach(control => {
        const itemId = control.dataset.itemId;
        const maxStock = parseInt(control.dataset.maxStock);
        const decreaseBtn = control.querySelector('.qty-decrease');
        const increaseBtn = control.querySelector('.qty-increase');
        const input = control.querySelector('.qty-input');
        
        // Update button states initially
        updateButtonStates(control);
        
        // Decrease button event
        decreaseBtn.addEventListener('click', function() {
            if (isUpdating[itemId]) return;
            const currentValue = parseInt(input.value) || 1;
            if (currentValue > 1) {
                const newValue = currentValue - 1;
                input.value = newValue;
                updateButtonStates(control);
                updateQuantity(itemId, newValue);
            }
        });
        
        // Increase button event  
        increaseBtn.addEventListener('click', function() {
            if (isUpdating[itemId]) return;
            const currentValue = parseInt(input.value) || 1;
            if (currentValue < maxStock) {
                const newValue = currentValue + 1;
                input.value = newValue;
                updateButtonStates(control);
                updateQuantity(itemId, newValue);
            }
        });
        
        // Input change event with debounce
        let inputTimeout;
        input.addEventListener('input', function() {
            if (isUpdating[itemId]) return;
            
            let value = parseInt(this.value) || 1;
            
            // Enforce limits
            if (value < 1) value = 1;
            if (value > maxStock) value = maxStock;
            
            this.value = value;
            updateButtonStates(control);
            
            // Debounce the update
            clearTimeout(inputTimeout);
            inputTimeout = setTimeout(() => {
                updateQuantity(itemId, value);
            }, 500);
        });
        
        // Prevent form submission on Enter
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.blur();
            }
        });
    });
}

function updateButtonStates(control) {
    const input = control.querySelector('.qty-input');
    const decreaseBtn = control.querySelector('.qty-decrease');
    const increaseBtn = control.querySelector('.qty-increase');
    const maxStock = parseInt(control.dataset.maxStock);
    const currentValue = parseInt(input.value) || 1;
    
    // Update button states
    decreaseBtn.disabled = currentValue <= 1;
    increaseBtn.disabled = currentValue >= maxStock;
    
    // Add visual feedback
    if (decreaseBtn.disabled) {
        decreaseBtn.classList.add('opacity-50');
    } else {
        decreaseBtn.classList.remove('opacity-50');
    }
    
    if (increaseBtn.disabled) {
        increaseBtn.classList.add('opacity-50');
    } else {
        increaseBtn.classList.remove('opacity-50');
    }
}

function updateQuantity(itemId, newQty) {
    if (newQty < 1 || isUpdating[itemId]) return;
    
    console.log(`Updating item ${itemId} to quantity ${newQty}`);
    
    // Set updating state
    isUpdating[itemId] = true;
    showLoadingState(itemId, true);
    
    const updateUrl = `{{ route('customer.cart.update', '') }}/${itemId}`;
    
    fetch(updateUrl, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ qty: parseInt(newQty) })
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Update response:', data);
        
        if (data.success) {
            // Update the subtotal
            const subtotalElement = document.getElementById(`subtotal-${itemId}`);
            if (subtotalElement) {
                subtotalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);
            }
            
            // Update cart total
            const cartTotalElement = document.getElementById('cart-total');
            const finalTotalElement = document.getElementById('final-total');
            
            if (cartTotalElement) {
                cartTotalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total);
            }
            if (finalTotalElement) {
                finalTotalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total);
            }
            
            // Update total items count
            updateTotalItems();
            
            // Update navbar cart count
            updateCartCount();
            
            // Update the input's original value
            const input = document.getElementById(`qty-${itemId}`);
            if (input) {
                input.dataset.originalValue = newQty;
            }
            
            // Show success feedback
            showSuccessFeedback(itemId);
            
        } else {
            console.error('Update failed:', data.message);
            showAlert('danger', data.message || 'Failed to update quantity');
            
            // Reset the quantity input to original value
            const input = document.getElementById(`qty-${itemId}`);
            if (input) {
                input.value = input.dataset.originalValue || 1;
                const control = input.closest('.quantity-control');
                updateButtonStates(control);
            }
        }
    })
    .catch(error => {
        console.error('Error updating quantity:', error);
        showAlert('danger', 'An error occurred while updating quantity.');
        
        // Reset the quantity input to original value
        const input = document.getElementById(`qty-${itemId}`);
        if (input) {
            input.value = input.dataset.originalValue || 1;
            const control = input.closest('.quantity-control');
            updateButtonStates(control);
        }
    })
    .finally(() => {
        // Clear updating state
        isUpdating[itemId] = false;
        showLoadingState(itemId, false);
    });
}

function showLoadingState(itemId, loading) {
    const control = document.querySelector(`[data-item-id="${itemId}"]`);
    if (!control) return;
    
    const input = control.querySelector('.qty-input');
    const buttons = control.querySelectorAll('button');
    
    if (loading) {
        input.classList.add('bg-light');
        buttons.forEach(btn => btn.classList.add('opacity-75'));
    } else {
        input.classList.remove('bg-light');
        buttons.forEach(btn => btn.classList.remove('opacity-75'));
    }
}

function showSuccessFeedback(itemId) {
    const control = document.querySelector(`[data-item-id="${itemId}"]`);
    if (!control) return;
    
    const input = control.querySelector('.qty-input');
    input.classList.add('border-success');
    setTimeout(() => {
        input.classList.remove('border-success');
    }, 1000);
}

function removeItem(itemId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    const removeUrl = `{{ route('customer.cart.remove', '') }}/${itemId}`;
    
    fetch(removeUrl, {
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
                location.reload();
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
    const totalItemsElement = document.getElementById('total-items');
    if (totalItemsElement) {
        totalItemsElement.textContent = totalItems;
    }
}
</script>
@endpush

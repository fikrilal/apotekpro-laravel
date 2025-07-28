@extends('layouts.admin')

@section('title', 'Edit Purchase Order - ApotekPro')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">Edit Purchase Order</h1>
                    <p class="text-muted mb-0">Update purchase order: {{ $purchase->Nota }}</p>
                </div>
                <div>
                    <a href="{{ route('purchases.show', $purchase->Nota) }}" class="btn btn-info me-2">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Purchase Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Purchase Order Form -->
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-edit"></i> Edit Purchase Order: {{ $purchase->Nota }}
            </h6>
        </div>

        <div class="card-body">
            <form action="{{ route('purchases.update', $purchase->Nota) }}" method="POST" id="purchaseForm">
                @csrf
                @method('PUT')
                
                <!-- Order Header Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Nota" class="form-label">Purchase Order Number</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="Nota" 
                                   value="{{ $purchase->Nota }}" 
                                   readonly>
                            <small class="text-muted">Purchase order number cannot be changed</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="TglNota" class="form-label">Purchase Date *</label>
                            <input type="date" 
                                   class="form-control @error('TglNota') is-invalid @enderror" 
                                   id="TglNota" 
                                   name="TglNota" 
                                   value="{{ old('TglNota', $purchase->TglNota->format('Y-m-d')) }}" 
                                   required>
                            @error('TglNota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="KdSupplier" class="form-label">Supplier *</label>
                            <select class="form-select @error('KdSupplier') is-invalid @enderror" 
                                    id="KdSupplier" 
                                    name="KdSupplier" 
                                    required>
                                <option value="">Select Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->KdSupplier }}" 
                                            {{ old('KdSupplier', $purchase->KdSupplier) == $supplier->KdSupplier ? 'selected' : '' }}>
                                        {{ $supplier->NmSupplier }} - {{ $supplier->Kota }}
                                    </option>
                                @endforeach
                            </select>
                            @error('KdSupplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="Diskon" class="form-label">Discount Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       class="form-control @error('Diskon') is-invalid @enderror" 
                                       id="Diskon" 
                                       name="Diskon" 
                                       value="{{ old('Diskon', $purchase->Diskon) }}" 
                                       min="0" 
                                       step="0.01">
                            </div>
                            @error('Diskon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Drug Selection Section -->
                <div class="card border-secondary mb-4">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-secondary">
                                <i class="fas fa-pills"></i> Order Items
                            </h6>
                            <button type="button" class="btn btn-sm btn-success" id="addDrugBtn">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div id="drugsList">
                            <!-- Existing drug items will be loaded here -->
                        </div>

                        @error('drugs')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="card border-info mb-4">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-info">
                            <i class="fas fa-calculator"></i> Order Summary
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-6">
                                        <strong>Total Items:</strong>
                                        <span id="totalItems" class="text-primary">0</span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Total Quantity:</strong>
                                        <span id="totalQuantity" class="text-primary">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-end">
                                    <div class="mb-1">
                                        <strong>Subtotal: Rp <span id="subtotal">0</span></strong>
                                    </div>
                                    <div class="mb-1">
                                        <span>Discount: Rp <span id="discountAmount">0</span></span>
                                    </div>
                                    <div class="border-top pt-2">
                                        <h5 class="text-success mb-0">
                                            <strong>Total: Rp <span id="finalTotal">0</span></strong>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning me-2">
                                <i class="fas fa-save"></i> Update Purchase Order
                            </button>
                            <a href="{{ route('purchases.show', $purchase->Nota) }}" class="btn btn-info me-2">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Drug Item Template -->
<template id="drugItemTemplate">
    <div class="drug-item border rounded p-3 mb-3" style="background-color: #f8f9fa;">
        <div class="row align-items-center">
            <div class="col-md-5">
                <label class="form-label">Drug *</label>
                <select class="form-select drug-select" name="drugs[INDEX][KdObat]" required>
                    <option value="">Select Drug</option>
                    @foreach($drugs as $drug)
                        <option value="{{ $drug->KdObat }}" 
                                data-name="{{ $drug->NmObat }}"
                                data-price="{{ $drug->HargaBeli }}"
                                data-stock="{{ $drug->Stok }}"
                                data-supplier="{{ $drug->supplier->NmSupplier }}">
                            {{ $drug->NmObat }} - {{ $drug->supplier->NmSupplier }} (Stock: {{ $drug->Stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Unit Price</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="text" class="form-control unit-price" readonly>
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantity *</label>
                <input type="number" 
                       class="form-control quantity-input" 
                       name="drugs[INDEX][Jumlah]" 
                       min="1" 
                       value="1" 
                       required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Subtotal</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="text" class="form-control line-total" readonly>
                </div>
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-drug">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let drugIndex = 0;
    
    // Existing purchase details
    const existingDetails = @json($purchase->purchaseDetails);
    
    // Add drug item
    document.getElementById('addDrugBtn').addEventListener('click', function() {
        addDrugItem();
    });
    
    // Load existing items
    existingDetails.forEach(detail => {
        addDrugItem(detail);
    });
    
    function addDrugItem(existingDetail = null) {
        const template = document.getElementById('drugItemTemplate').content.cloneNode(true);
        const drugsList = document.getElementById('drugsList');
        
        // Replace INDEX with actual index
        template.querySelectorAll('[name*="INDEX"]').forEach(element => {
            element.name = element.name.replace('INDEX', drugIndex);
        });
        
        // Add event listeners
        const drugItem = template.querySelector('.drug-item');
        const drugSelect = template.querySelector('.drug-select');
        const quantityInput = template.querySelector('.quantity-input');
        const removeBtn = template.querySelector('.remove-drug');
        
        // Set existing values if editing
        if (existingDetail) {
            drugSelect.value = existingDetail.KdObat;
            quantityInput.value = existingDetail.Jumlah;
            updateDrugPrice(drugSelect);
        }
        
        drugSelect.addEventListener('change', function() {
            updateDrugPrice(this);
            calculateTotals();
        });
        
        quantityInput.addEventListener('input', function() {
            updateLineTotal(this.closest('.drug-item'));
            calculateTotals();
        });
        
        removeBtn.addEventListener('click', function() {
            drugItem.remove();
            calculateTotals();
        });
        
        drugsList.appendChild(template);
        drugIndex++;
        
        calculateTotals();
    }
    
    function updateDrugPrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const drugItem = selectElement.closest('.drug-item');
        const unitPriceInput = drugItem.querySelector('.unit-price');
        
        if (selectedOption.value) {
            const price = parseFloat(selectedOption.dataset.price) || 0;
            unitPriceInput.value = formatNumber(price);
            updateLineTotal(drugItem);
        } else {
            unitPriceInput.value = '';
            drugItem.querySelector('.line-total').value = '';
        }
    }
    
    function updateLineTotal(drugItem) {
        const unitPriceInput = drugItem.querySelector('.unit-price');
        const quantityInput = drugItem.querySelector('.quantity-input');
        const lineTotalInput = drugItem.querySelector('.line-total');
        
        const unitPrice = parseFloat(unitPriceInput.value.replace(/[.,]/g, '')) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        const lineTotal = unitPrice * quantity;
        
        lineTotalInput.value = formatNumber(lineTotal);
    }
    
    function calculateTotals() {
        let totalItems = 0;
        let totalQuantity = 0;
        let subtotal = 0;
        
        document.querySelectorAll('.drug-item').forEach(item => {
            const drugSelect = item.querySelector('.drug-select');
            const quantityInput = item.querySelector('.quantity-input');
            const lineTotalInput = item.querySelector('.line-total');
            
            if (drugSelect.value && quantityInput.value) {
                totalItems++;
                totalQuantity += parseInt(quantityInput.value) || 0;
                subtotal += parseFloat(lineTotalInput.value.replace(/[.,]/g, '')) || 0;
            }
        });
        
        const discount = parseFloat(document.getElementById('Diskon').value) || 0;
        const finalTotal = subtotal - discount;
        
        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('totalQuantity').textContent = totalQuantity;
        document.getElementById('subtotal').textContent = formatNumber(subtotal);
        document.getElementById('discountAmount').textContent = formatNumber(discount);
        document.getElementById('finalTotal').textContent = formatNumber(finalTotal);
    }
    
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
    
    // Update discount calculation
    document.getElementById('Diskon').addEventListener('input', calculateTotals);
    
    // Form validation
    document.getElementById('purchaseForm').addEventListener('submit', function(e) {
        const drugItems = document.querySelectorAll('.drug-item');
        let hasValidItems = false;
        
        drugItems.forEach(item => {
            const drugSelect = item.querySelector('.drug-select');
            const quantityInput = item.querySelector('.quantity-input');
            
            if (drugSelect.value && quantityInput.value && quantityInput.value > 0) {
                hasValidItems = true;
            }
        });
        
        if (!hasValidItems) {
            e.preventDefault();
            alert('Please add at least one item to the purchase order.');
            return false;
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.drug-item {
    transition: all 0.3s ease;
}
.drug-item:hover {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
</style>
@endpush

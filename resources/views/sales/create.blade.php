@extends('layouts.admin')

@section('title', 'New Sale Transaction - ApotekPro')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">New Sale Transaction</h1>
                    <p class="text-muted mb-0">Create new point-of-sale transaction</p>
                </div>
                <div>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Sales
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

    <!-- Sale Transaction Form -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-cash-register"></i> Sale Transaction Details
            </h6>
        </div>

        <div class="card-body">
            <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                @csrf
                
                <!-- Transaction Header Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Nota" class="form-label">Sale Transaction Number *</label>
                            <input type="text" 
                                   class="form-control @error('Nota') is-invalid @enderror" 
                                   id="Nota" 
                                   name="Nota" 
                                   value="{{ old('Nota', $saleNumber) }}" 
                                   readonly>
                            @error('Nota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="TglNota" class="form-label">Transaction Date *</label>
                            <input type="date" 
                                   class="form-control @error('TglNota') is-invalid @enderror" 
                                   id="TglNota" 
                                   name="TglNota" 
                                   value="{{ old('TglNota', date('Y-m-d')) }}" 
                                   required>
                            @error('TglNota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="KdPelanggan" class="form-label">Customer *</label>
                            <select class="form-select @error('KdPelanggan') is-invalid @enderror" 
                                    id="KdPelanggan" 
                                    name="KdPelanggan" 
                                    required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->KdPelanggan }}" 
                                            {{ old('KdPelanggan') == $customer->KdPelanggan ? 'selected' : '' }}>
                                        {{ $customer->NmPelanggan }} ({{ $customer->KdPelanggan }})
                                    </option>
                                @endforeach
                            </select>
                            @error('KdPelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Items Section -->
                <div class="card border-light mb-4">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-pills"></i> Items to Sell
                            </h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Simple Search -->
                        <div class="mb-4">
                            <label class="form-label">Add Items (type to search and click to add)</label>
                            <input type="text" class="form-control form-control-lg" id="drugSearch" 
                                   placeholder="Type drug name here..." autocomplete="off">
                            <div id="searchResults" class="mt-2"></div>
                        </div>

                        <!-- Selected Items List -->
                        <div id="selectedItems">
                            <p class="text-muted">No items added yet. Start typing above to search for drugs.</p>
                        </div>
                        
                        @error('drugs')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Total Section -->
                <div class="row mb-4">
                    <div class="col-md-6 offset-md-6">
                        <div class="card border-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <strong>Total Amount:</strong>
                                    <strong class="text-success" id="totalAmount">Rp 0</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i> Complete Sale
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = 0;
    let selectedItems = [];
    
    const drugSearch = document.getElementById('drugSearch');
    const searchResults = document.getElementById('searchResults');
    const selectedItemsContainer = document.getElementById('selectedItems');
    const saleForm = document.getElementById('saleForm');
    
    if (!drugSearch) {
        console.error('drugSearch element not found!');
        return;
    }
    
    // Real-time search as you type
    let searchTimeout;
    drugSearch.addEventListener('input', function() {
        console.log('Input event triggered! Value:', this.value);
        const query = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            searchResults.innerHTML = '';
            return;
        }
        
        searchTimeout = setTimeout(() => {
            fetch(`/sales-search-drugs?q=${encodeURIComponent(query)}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }
                    return response.json();
                })
                .then(drugs => {
                    displaySearchResults(drugs);
                })
                .catch(error => {
                    console.error('Search error:', error);
                    searchResults.innerHTML = '<div class="alert alert-danger">Search failed. Please try again.</div>';
                });
        }, 300);
    });
    
    function displaySearchResults(drugResults) {
        if (drugResults.length === 0) {
            searchResults.innerHTML = '<div class="alert alert-info">No drugs found matching your search.</div>';
            return;
        }

        let html = '<div class="list-group">';
        drugResults.forEach(drug => {
            html += `
                <div class="list-group-item list-group-item-action drug-search-item" style="cursor: pointer;" 
                     data-drug-id="${drug.KdObat}" 
                     data-drug-name="${drug.NmObat}" 
                     data-drug-price="${drug.HargaJual}" 
                     data-drug-stock="${drug.Stok}" 
                     data-drug-unit="${drug.Satuan}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">${drug.NmObat}</h6>
                            <small class="text-muted">${drug.KdObat} - Stock: ${drug.Stok} ${drug.Satuan}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary">Rp ${parseFloat(drug.HargaJual).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        
        searchResults.innerHTML = html;
    }
    
    // Event delegation for drug search results
    searchResults.addEventListener('click', function(e) {
        const drugItem = e.target.closest('.drug-search-item');
        if (drugItem) {
            const drugId = drugItem.dataset.drugId;
            const drugName = drugItem.dataset.drugName;
            const drugPrice = drugItem.dataset.drugPrice;
            const drugStock = drugItem.dataset.drugStock;
            const drugUnit = drugItem.dataset.drugUnit;
            
            addToCart(drugId, drugName, drugPrice, drugStock, drugUnit);
        }
    });
    
    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!drugSearch.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.innerHTML = '';
        }
    });
    
    function addToCart(KdObat, NmObat, HargaJual, Stok, Satuan) {
        console.log('addToCart called with:', {KdObat, NmObat, HargaJual, Stok, Satuan});
        
        const drug = {
            KdObat: KdObat,
            NmObat: NmObat,
            HargaJual: parseFloat(HargaJual),
            Stok: parseInt(Stok),
            Satuan: Satuan
        };
        
        console.log('Drug object created:', drug);
        // Check if already exists
        const exists = selectedItems.find(item => item.KdObat === drug.KdObat);
        if (exists) {
            console.log('Drug already exists, increasing quantity');
            // Just increase quantity
            exists.Jumlah++;
            renderSelectedItems();
            return;
        }
        
        // Add new item
        console.log('Adding new item to cart');
        const item = {
            index: itemIndex++,
            KdObat: drug.KdObat,
            NmObat: drug.NmObat,
            HargaJual: parseFloat(drug.HargaJual),
            Stok: drug.Stok,
            Satuan: drug.Satuan,
            Jumlah: 1
        };
        
        console.log('New item created:', item);
        selectedItems.push(item);
        console.log('selectedItems array now:', selectedItems);
        renderSelectedItems();
        
        // Clear search
        drugSearch.value = '';
        searchResults.innerHTML = '';
    }
    
    function renderSelectedItems() {
        console.log('renderSelectedItems called with items:', selectedItems);
        selectedItemsContainer.innerHTML = '';
        
        if (selectedItems.length === 0) {
            console.log('No items to render, showing empty message');
            selectedItemsContainer.innerHTML = '<p class="text-muted">No items added yet. Start typing above to search for drugs.</p>';
            return;
        }
        
        console.log('Rendering', selectedItems.length, 'items');
        
        selectedItems.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'border rounded p-3 mb-3 bg-light';
            itemDiv.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <h6 class="mb-1">${item.NmObat}</h6>
                        <small class="text-muted">${item.KdObat} • Stock: ${item.Stok} ${item.Satuan}</small>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control quantity-input" 
                               value="${item.Jumlah}" min="1" max="${item.Stok}"
                               data-index="${item.index}">
                        <small class="text-muted">Qty</small>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control price-input" 
                               value="${item.HargaJual}" step="0.01" min="0"
                               data-index="${item.index}">
                        <small class="text-muted">Price</small>
                    </div>
                    <div class="col-md-2">
                        <div class="fw-bold text-success subtotal-display">
                            Rp ${(item.Jumlah * item.HargaJual).toLocaleString('id-ID')}
                        </div>
                        <small class="text-muted">Subtotal</small>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm remove-item-btn"
                                data-index="${item.index}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Hidden inputs -->
                <input type="hidden" name="drugs[${item.index}][KdObat]" value="${item.KdObat}">
                <input type="hidden" name="drugs[${item.index}][Jumlah]" value="${item.Jumlah}" class="hidden-quantity">
                <input type="hidden" name="drugs[${item.index}][HargaJual]" value="${item.HargaJual}" class="hidden-price">
            `;
            
            selectedItemsContainer.appendChild(itemDiv);
        });
        
        attachEventListeners();
        calculateTotal();
    }
    
    function attachEventListeners() {
        // Quantity changes
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', function() {
                const index = parseInt(this.dataset.index);
                const item = selectedItems.find(i => i.index === index);
                if (item) {
                    item.Jumlah = parseInt(this.value) || 1;
                    updateHiddenInput(index, 'Jumlah', item.Jumlah);
                    updateSubtotal(index);
                }
            });
        });
        
        // Price changes
        document.querySelectorAll('.price-input').forEach(input => {
            input.addEventListener('input', function() {
                const index = parseInt(this.dataset.index);
                const item = selectedItems.find(i => i.index === index);
                if (item) {
                    item.HargaJual = parseFloat(this.value) || 0;
                    updateHiddenInput(index, 'HargaJual', item.HargaJual);
                    updateSubtotal(index);
                }
            });
        });
        
        // Remove item
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = parseInt(this.dataset.index);
                selectedItems = selectedItems.filter(item => item.index !== index);
                renderSelectedItems();
            });
        });
    }
    
    function updateHiddenInput(index, field, value) {
        const hiddenInput = document.querySelector(`input[name="drugs[${index}][${field}]"]`);
        if (hiddenInput) {
            hiddenInput.value = value;
        }
    }
    
    function updateSubtotal(index) {
        const item = selectedItems.find(i => i.index === index);
        if (item) {
            const subtotal = item.Jumlah * item.HargaJual;
            const subtotalDisplay = document.querySelector(`[data-index="${index}"]`).closest('.border').querySelector('.subtotal-display');
            if (subtotalDisplay) {
                subtotalDisplay.textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
            }
            calculateTotal();
        }
    }
    
    function calculateTotal() {
        const total = selectedItems.reduce((sum, item) => sum + (item.Jumlah * item.HargaJual), 0);
        document.getElementById('totalAmount').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }
    
    // Form validation and submission
    console.log('Attaching form submit event listener to:', saleForm);
    if (!saleForm) {
        console.error('saleForm element not found! Cannot attach submit listener.');
        return;
    }
    
    saleForm.addEventListener('submit', function(e) {
        console.log('🚀 FORM SUBMIT EVENT TRIGGERED!');
        console.log('Event object:', e);
        console.log('Selected items at submission:', selectedItems);
        if (selectedItems.length === 0) {
            e.preventDefault();
            alert('Please add at least one item to the sale.');
            return;
        }
        
        console.log('Form submission - adding hidden inputs for:', selectedItems);
        
        // Clear any existing hidden inputs
        this.querySelectorAll('input[name^="drugs["]').forEach(input => input.remove());
        
        // Add hidden inputs for each selected item
        selectedItems.forEach((item, index) => {
            // Create hidden inputs for each drug
            const kdObatInput = document.createElement('input');
            kdObatInput.type = 'hidden';
            kdObatInput.name = `drugs[${index}][KdObat]`;
            kdObatInput.value = item.KdObat;
            this.appendChild(kdObatInput);
            
            const jumlahInput = document.createElement('input');
            jumlahInput.type = 'hidden';
            jumlahInput.name = `drugs[${index}][Jumlah]`;
            jumlahInput.value = parseInt(item.Jumlah);
            this.appendChild(jumlahInput);
            
            const hargaInput = document.createElement('input');
            hargaInput.type = 'hidden';
            hargaInput.name = `drugs[${index}][HargaJual]`;
            hargaInput.value = parseFloat(item.HargaJual);
            this.appendChild(hargaInput);
            
            console.log(`Added hidden inputs for item ${index}:`, {
                KdObat: item.KdObat,
                Jumlah: item.Jumlah,
                HargaJual: item.HargaJual
            });
        });
        
        console.log('Form ready to submit with', selectedItems.length, 'items');
    });
    
    // Add click listener to submit button for debugging
    const submitBtn = document.getElementById('submitBtn');
    if (submitBtn) {
        console.log('Adding click listener to submit button:', submitBtn);
        submitBtn.addEventListener('click', function(e) {
            console.log('🔘 SUBMIT BUTTON CLICKED!');
            console.log('Button element:', this);
            console.log('Click event:', e);
        });
    } else {
        console.error('Submit button not found!');
    }
    
    // Focus search on page load
    drugSearch.focus();
});
</script>
@endpush

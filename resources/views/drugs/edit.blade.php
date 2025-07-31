@extends('layouts.admin')

@section('page-title', 'Edit Drug')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('drugs.index') }}">Drugs</a></li>
    <li class="breadcrumb-item"><a href="{{ route('drugs.show', $drug->KdObat) }}">{{ $drug->NmObat }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Edit Drug</h1>
            <p class="text-muted">Update drug information: {{ $drug->NmObat }}</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('drugs.show', $drug->KdObat) }}" class="btn btn-info me-2">
                <i class="fas fa-eye"></i> View Drug
            </a>
            <a href="{{ route('drugs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Inventory
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Drug Information</h5>
                    <small class="text-muted">Drug Code: {{ $drug->KdObat }}</small>
                </div>
                <div class="card-body">
                    <form action="{{ route('drugs.update', $drug->KdObat) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Drug Code (Read-only) -->
                        <div class="mb-3">
                            <label for="KdObat" class="form-label">Drug Code</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="KdObat" 
                                   value="{{ $drug->KdObat }}" 
                                   readonly>
                            <div class="form-text">Drug code cannot be changed after creation</div>
                        </div>

                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="NmObat" class="form-label">Drug Name *</label>
                                    <input type="text" 
                                           class="form-control @error('NmObat') is-invalid @enderror" 
                                           id="NmObat" 
                                           name="NmObat" 
                                           value="{{ old('NmObat', $drug->NmObat) }}" 
                                           maxlength="100"
                                           required>
                                    @error('NmObat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Jenis" class="form-label">Type *</label>
                                    <input type="text" 
                                           class="form-control @error('Jenis') is-invalid @enderror" 
                                           id="Jenis" 
                                           name="Jenis" 
                                           value="{{ old('Jenis', $drug->Jenis) }}" 
                                           maxlength="50"
                                           placeholder="e.g., Tablet, Syrup, Capsule"
                                           required>
                                    @error('Jenis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Satuan" class="form-label">Unit *</label>
                                    <input type="text" 
                                           class="form-control @error('Satuan') is-invalid @enderror" 
                                           id="Satuan" 
                                           name="Satuan" 
                                           value="{{ old('Satuan', $drug->Satuan) }}" 
                                           maxlength="20"
                                           placeholder="e.g., Box, Bottle, Strip"
                                           required>
                                    @error('Satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status">
                                        <option value="active" {{ old('status', $drug->status) == 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="inactive" {{ old('status', $drug->status) == 'inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Drug Image -->
                        <div class="mb-3">
                            <label for="img" class="form-label">Drug Image</label>
                            @if($drug->img)
                                <div class="mb-2">
                                    <img src="{{ asset($drug->img) }}" alt="{{ $drug->NmObat }}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                    <div class="form-text">Current image</div>
                                </div>
                            @endif
                            <input type="file" 
                                   class="form-control @error('img') is-invalid @enderror" 
                                   id="img" 
                                   name="img" 
                                   accept="image/*">
                            @error('img')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Upload new image (JPEG, PNG, JPG, GIF) - Max 2MB. Leave empty to keep current image.</div>
                        </div>

                        <!-- Expiry Date -->
                        <div class="mb-3">
                            <label for="TanggalKadaluarsa" class="form-label">Expiry Date</label>
                            <input type="date" 
                                   class="form-control @error('TanggalKadaluarsa') is-invalid @enderror" 
                                   id="TanggalKadaluarsa" 
                                   name="TanggalKadaluarsa" 
                                   value="{{ old('TanggalKadaluarsa', $drug->TanggalKadaluarsa ? $drug->TanggalKadaluarsa->format('Y-m-d') : '') }}"
                                   min="{{ date('Y-m-d') }}">
                            @error('TanggalKadaluarsa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Leave empty if the drug doesn't have an expiry date</div>
                        </div>

                        <!-- Supplier -->
                        <div class="mb-3">
                            <label for="KdSupplier" class="form-label">Supplier *</label>
                            <select class="form-select @error('KdSupplier') is-invalid @enderror" 
                                    id="KdSupplier" 
                                    name="KdSupplier" 
                                    required>
                                <option value="">Select Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->KdSupplier }}" 
                                            {{ old('KdSupplier', $drug->KdSupplier) == $supplier->KdSupplier ? 'selected' : '' }}>
                                        {{ $supplier->KdSupplier }} - {{ $supplier->NmSupplier }}
                                    </option>
                                @endforeach
                            </select>
                            @error('KdSupplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pricing and Stock -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="HargaBeli" class="form-label">Buy Price (Rp) *</label>
                                    <input type="number" 
                                           class="form-control @error('HargaBeli') is-invalid @enderror" 
                                           id="HargaBeli" 
                                           name="HargaBeli" 
                                           value="{{ old('HargaBeli', $drug->HargaBeli) }}" 
                                           min="0"
                                           step="0.01"
                                           required>
                                    @error('HargaBeli')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="HargaJual" class="form-label">Sell Price (Rp) *</label>
                                    <input type="number" 
                                           class="form-control @error('HargaJual') is-invalid @enderror" 
                                           id="HargaJual" 
                                           name="HargaJual" 
                                           value="{{ old('HargaJual', $drug->HargaJual) }}" 
                                           min="0"
                                           step="0.01"
                                           required>
                                    @error('HargaJual')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Must be greater than or equal to buy price</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="Stok" class="form-label">Current Stock *</label>
                                    <input type="number" 
                                           class="form-control @error('Stok') is-invalid @enderror" 
                                           id="Stok" 
                                           name="Stok" 
                                           value="{{ old('Stok', $drug->Stok) }}" 
                                           min="0"
                                           required>
                                    @error('Stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($drug->Stok <= 10)
                                        <div class="form-text text-warning">
                                            <i class="fas fa-exclamation-triangle"></i> Current stock is low
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Current vs New Values Summary -->
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="card-title">Current Information Summary</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <small class="text-muted">Current Stock</small>
                                        <div class="fw-bold">{{ $drug->Stok }} {{ $drug->Satuan }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Buy Price</small>
                                        <div class="fw-bold">Rp {{ number_format($drug->HargaBeli, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Sell Price</small>
                                        <div class="fw-bold">Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Status</small>
                                        <div class="fw-bold">
                                            <span class="badge {{ $drug->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($drug->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Update Drug
                                </button>
                                <a href="{{ route('drugs.show', $drug->KdObat) }}" class="btn btn-info ms-2">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                                <a href="{{ route('drugs.index') }}" class="btn btn-secondary ms-2">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate suggested sell price when buy price changes
document.getElementById('HargaBeli').addEventListener('input', function() {
    const buyPrice = parseFloat(this.value) || 0;
    const sellPriceField = document.getElementById('HargaJual');
    const currentSellPrice = parseFloat(sellPriceField.value) || 0;
    
    // Only suggest new price if current sell price is less than new buy price
    if (currentSellPrice < buyPrice) {
        const suggestedPrice = Math.ceil(buyPrice * 1.2);
        sellPriceField.value = suggestedPrice;
    }
});

// Warn if sell price is less than buy price
document.getElementById('HargaJual').addEventListener('input', function() {
    const buyPrice = parseFloat(document.getElementById('HargaBeli').value) || 0;
    const sellPrice = parseFloat(this.value) || 0;
    
    if (sellPrice < buyPrice && sellPrice > 0) {
        this.classList.add('is-invalid');
        let feedback = this.parentNode.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            this.parentNode.appendChild(feedback);
        }
        feedback.textContent = 'Sell price should not be less than buy price';
    } else {
        this.classList.remove('is-invalid');
        const feedback = this.parentNode.querySelector('.invalid-feedback');
        if (feedback && !feedback.textContent.includes('required')) {
            feedback.remove();
        }
    }
});
</script>
@endsection
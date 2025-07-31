@extends('layouts.admin')

@section('title', 'Add New Drug')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Add New Drug</h1>
            <p class="text-muted">Add a new drug to inventory</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('drugs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Inventory
            </a>
        </div>
    </div>

    <!-- Create Form -->
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Drug Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('drugs.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="KdObat" class="form-label">Drug Code *</label>
                                    <input type="text" 
                                           class="form-control @error('KdObat') is-invalid @enderror" 
                                           id="KdObat" 
                                           name="KdObat" 
                                           value="{{ old('KdObat') }}" 
                                           maxlength="20"
                                           required>
                                    @error('KdObat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="NmObat" class="form-label">Drug Name *</label>
                                    <input type="text" 
                                           class="form-control @error('NmObat') is-invalid @enderror" 
                                           id="NmObat" 
                                           name="NmObat" 
                                           value="{{ old('NmObat') }}" 
                                           maxlength="100"
                                           required>
                                    @error('NmObat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Jenis" class="form-label">Type *</label>
                                    <input type="text" 
                                           class="form-control @error('Jenis') is-invalid @enderror" 
                                           id="Jenis" 
                                           name="Jenis" 
                                           value="{{ old('Jenis') }}" 
                                           maxlength="50"
                                           placeholder="e.g., Tablet, Syrup, Capsule"
                                           required>
                                    @error('Jenis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Satuan" class="form-label">Unit *</label>
                                    <input type="text" 
                                           class="form-control @error('Satuan') is-invalid @enderror" 
                                           id="Satuan" 
                                           name="Satuan" 
                                           value="{{ old('Satuan') }}" 
                                           maxlength="20"
                                           placeholder="e.g., Box, Bottle, Strip"
                                           required>
                                    @error('Satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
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
                                            {{ old('KdSupplier') == $supplier->KdSupplier ? 'selected' : '' }}>
                                        {{ $supplier->KdSupplier }} - {{ $supplier->NmSupplier }}
                                    </option>
                                @endforeach
                            </select>
                            @error('KdSupplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pricing -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="HargaBeli" class="form-label">Buy Price (Rp) *</label>
                                    <input type="number" 
                                           class="form-control @error('HargaBeli') is-invalid @enderror" 
                                           id="HargaBeli" 
                                           name="HargaBeli" 
                                           value="{{ old('HargaBeli') }}" 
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
                                           value="{{ old('HargaJual') }}" 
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
                                    <label for="Stok" class="form-label">Initial Stock *</label>
                                    <input type="number" 
                                           class="form-control @error('Stok') is-invalid @enderror" 
                                           id="Stok" 
                                           name="Stok" 
                                           value="{{ old('Stok') }}" 
                                           min="0"
                                           required>
                                    @error('Stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Drug Image -->
                        <div class="mb-3">
                            <label for="img" class="form-label">Drug Image</label>
                            <input type="file" 
                                   class="form-control @error('img') is-invalid @enderror" 
                                   id="img" 
                                   name="img" 
                                   accept="image/*">
                            @error('img')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Upload image (JPEG, PNG, JPG, GIF) - Max 2MB</div>
                        </div>

                        <!-- Expiry Date -->
                        <div class="mb-3">
                            <label for="TanggalKadaluarsa" class="form-label">Expiry Date</label>
                            <input type="date" 
                                   class="form-control @error('TanggalKadaluarsa') is-invalid @enderror" 
                                   id="TanggalKadaluarsa" 
                                   name="TanggalKadaluarsa" 
                                   value="{{ old('TanggalKadaluarsa') }}"
                                   min="{{ date('Y-m-d') }}">
                            @error('TanggalKadaluarsa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Leave empty if the drug doesn't have an expiry date</div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Create Drug
                                </button>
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
// Auto-calculate suggested sell price
document.getElementById('HargaBeli').addEventListener('input', function() {
    const buyPrice = parseFloat(this.value) || 0;
    const sellPriceField = document.getElementById('HargaJual');
    
    // Suggest 20% markup if sell price is empty
    if (!sellPriceField.value) {
        const suggestedPrice = Math.ceil(buyPrice * 1.2);
        sellPriceField.value = suggestedPrice;
    }
});
</script>
@endsection

@extends('layouts.admin')

@section('title', 'Edit Supplier')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Edit Supplier</h1>
            <p class="text-muted">Update supplier information</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('suppliers.show', $supplier->KdSupplier) }}" class="btn btn-info me-2">
                <i class="fas fa-eye"></i> View Details
            </a>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Suppliers
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Update Supplier Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('suppliers.update', $supplier->KdSupplier) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="KdSupplier" class="form-label">Supplier Code *</label>
                                    <input type="text" 
                                           class="form-control @error('KdSupplier') is-invalid @enderror" 
                                           id="KdSupplier" 
                                           name="KdSupplier" 
                                           value="{{ old('KdSupplier', $supplier->KdSupplier) }}" 
                                           maxlength="20"
                                           required>
                                    @error('KdSupplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="NmSupplier" class="form-label">Supplier Name *</label>
                                    <input type="text" 
                                           class="form-control @error('NmSupplier') is-invalid @enderror" 
                                           id="NmSupplier" 
                                           name="NmSupplier" 
                                           value="{{ old('NmSupplier', $supplier->NmSupplier) }}" 
                                           maxlength="100"
                                           required>
                                    @error('NmSupplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="Alamat" class="form-label">Address *</label>
                            <textarea class="form-control @error('Alamat') is-invalid @enderror" 
                                      id="Alamat" 
                                      name="Alamat" 
                                      rows="3" 
                                      maxlength="255"
                                      required>{{ old('Alamat', $supplier->Alamat) }}</textarea>
                            @error('Alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Kota" class="form-label">City *</label>
                                    <input type="text" 
                                           class="form-control @error('Kota') is-invalid @enderror" 
                                           id="Kota" 
                                           name="Kota" 
                                           value="{{ old('Kota', $supplier->Kota) }}" 
                                           maxlength="50"
                                           required>
                                    @error('Kota')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Telpon" class="form-label">Phone *</label>
                                    <input type="text" 
                                           class="form-control @error('Telpon') is-invalid @enderror" 
                                           id="Telpon" 
                                           name="Telpon" 
                                           value="{{ old('Telpon', $supplier->Telpon) }}" 
                                           maxlength="20"
                                           required>
                                    @error('Telpon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Supplier
                                </button>
                                <a href="{{ route('suppliers.show', $supplier->KdSupplier) }}" class="btn btn-info ms-2">
                                    View Details
                                </a>
                                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary ms-2">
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
@endsection

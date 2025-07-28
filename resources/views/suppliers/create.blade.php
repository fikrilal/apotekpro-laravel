@extends('layouts.admin')

@section('title', 'Add New Supplier')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Add New Supplier</h1>
            <p class="text-muted">Create a new supplier record</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Suppliers
            </a>
        </div>
    </div>

    <!-- Create Form -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Supplier Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('suppliers.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="KdSupplier" class="form-label">Supplier Code *</label>
                                    <input type="text" 
                                           class="form-control @error('KdSupplier') is-invalid @enderror" 
                                           id="KdSupplier" 
                                           name="KdSupplier" 
                                           value="{{ old('KdSupplier') }}" 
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
                                           value="{{ old('NmSupplier') }}" 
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
                                      required>{{ old('Alamat') }}</textarea>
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
                                           value="{{ old('Kota') }}" 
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
                                           value="{{ old('Telpon') }}" 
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
                                    <i class="fas fa-save"></i> Create Supplier
                                </button>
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

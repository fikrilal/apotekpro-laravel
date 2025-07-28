@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Edit Customer</h1>
            <p class="text-muted">Update customer information</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('customers.show', $customer->KdPelanggan) }}" class="btn btn-info me-2">
                <i class="fas fa-eye"></i> View Details
            </a>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Customers
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Update Customer Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('customers.update', $customer->KdPelanggan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="KdPelanggan" class="form-label">Customer Code *</label>
                                    <input type="text" 
                                           class="form-control @error('KdPelanggan') is-invalid @enderror" 
                                           id="KdPelanggan" 
                                           name="KdPelanggan" 
                                           value="{{ old('KdPelanggan', $customer->KdPelanggan) }}" 
                                           maxlength="20"
                                           required>
                                    @error('KdPelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="NmPelanggan" class="form-label">Customer Name *</label>
                                    <input type="text" 
                                           class="form-control @error('NmPelanggan') is-invalid @enderror" 
                                           id="NmPelanggan" 
                                           name="NmPelanggan" 
                                           value="{{ old('NmPelanggan', $customer->NmPelanggan) }}" 
                                           maxlength="100"
                                           required>
                                    @error('NmPelanggan')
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
                                      required>{{ old('Alamat', $customer->Alamat) }}</textarea>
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
                                           value="{{ old('Kota', $customer->Kota) }}" 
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
                                           value="{{ old('Telpon', $customer->Telpon) }}" 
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
                                    <i class="fas fa-save"></i> Update Customer
                                </button>
                                <a href="{{ route('customers.show', $customer->KdPelanggan) }}" class="btn btn-info ms-2">
                                    View Details
                                </a>
                                <a href="{{ route('customers.index') }}" class="btn btn-secondary ms-2">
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

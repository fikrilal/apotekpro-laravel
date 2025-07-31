@extends('layouts.admin')

@section('page-title', 'Drug Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('drugs.index') }}">Drugs</a></li>
    <li class="breadcrumb-item active">{{ $drug->NmObat }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0 text-gray-800">{{ $drug->NmObat }}</h1>
            <p class="text-muted">Drug Code: {{ $drug->KdObat }}</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('drugs.edit', $drug->KdObat) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit Drug
            </a>
            <a href="{{ route('drugs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Drug Image -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Drug Image</h5>
                </div>
                <div class="card-body text-center">
                    @if($drug->img)
                        <img src="{{ asset($drug->img) }}" alt="{{ $drug->NmObat }}" class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                            <div class="text-center">
                                <i class="fas fa-pills fa-4x text-muted mb-3"></i>
                                <p class="text-muted">No image available</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Drug Information -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Drug Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Drug Code</label>
                            <p class="form-control-plaintext">{{ $drug->KdObat }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Drug Name</label>
                            <p class="form-control-plaintext">{{ $drug->NmObat }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Type</label>
                            <p class="form-control-plaintext">{{ $drug->Jenis }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Unit</label>
                            <p class="form-control-plaintext">{{ $drug->Satuan }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Supplier</label>
                            <p class="form-control-plaintext">
                                @if($drug->supplier)
                                    {{ $drug->supplier->NmSupplier }}
                                    <small class="text-muted">({{ $drug->supplier->KdSupplier }})</small>
                                @else
                                    <span class="text-muted">No supplier assigned</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <p class="form-control-plaintext">
                                <span class="badge {{ $drug->status === 'active' ? 'bg-success' : 'bg-secondary' }} fs-6">
                                    {{ ucfirst($drug->status) }}
                                </span>
                            </p>
                        </div>
                        @if($drug->TanggalKadaluarsa)
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Expiry Date</label>
                            <p class="form-control-plaintext">
                                {{ $drug->TanggalKadaluarsa->format('d M Y') }}
                                @if($drug->TanggalKadaluarsa->isPast())
                                    <span class="badge bg-danger ms-2">Expired</span>
                                @elseif($drug->TanggalKadaluarsa->diffInDays(now()) <= 30)
                                    <span class="badge bg-warning text-dark ms-2">Expiring Soon</span>
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock and Pricing Information -->
        <div class="col-md-4">
            <!-- Stock Information -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Stock Information</h5>
                </div>
                <div class="card-body text-center">
                    <div class="display-4 mb-2">
                        <span class="badge {{ $drug->Stok <= 5 ? 'bg-danger' : ($drug->Stok <= 10 ? 'bg-warning text-dark' : 'bg-success') }} fs-1">
                            {{ $drug->Stok }}
                        </span>
                    </div>
                    <p class="text-muted mb-0">{{ $drug->Satuan }} available</p>
                    @if($drug->Stok <= 10)
                        <div class="alert alert-warning alert-sm mt-2">
                            <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pricing Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Pricing</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Buy Price</label>
                        <p class="form-control-plaintext text-success fs-5">
                            Rp {{ number_format($drug->HargaBeli, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sell Price</label>
                        <p class="form-control-plaintext text-primary fs-5">
                            Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}
                        </p>
                    </div>
                    <hr>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Profit Margin</label>
                        <p class="form-control-plaintext">
                            @php
                                $profit = $drug->HargaJual - $drug->HargaBeli;
                                $margin = $drug->HargaBeli > 0 ? ($profit / $drug->HargaBeli) * 100 : 0;
                            @endphp
                            Rp {{ number_format($profit, 0, ',', '.') }}
                            <small class="text-muted">({{ number_format($margin, 1) }}%)</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Actions</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('drugs.edit', $drug->KdObat) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Drug
                        </a>
                        <a href="{{ route('drugs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                        <form action="{{ route('drugs.destroy', $drug->KdObat) }}" 
                              method="POST" 
                              style="display: inline-block;"
                              onsubmit="return confirm('Are you sure you want to delete this drug? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Drug
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
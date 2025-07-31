@extends('layouts.admin')

@section('title', 'Drug Inventory')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Drug Inventory</h1>
            <p class="text-muted">Manage pharmacy drug inventory</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('drugs.create') }}" class="btn btn-primary me-2">
                <i class="fas fa-plus"></i> Add New Drug
            </a>
            <a href="{{ route('drugs.low-stock') }}" class="btn btn-warning">
                <i class="fas fa-exclamation-triangle"></i> Low Stock
            </a>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('drugs.search') }}" method="GET" class="d-flex">
                <input type="text" 
                       class="form-control me-2" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Search drugs by name or code...">
                <button type="submit" class="btn btn-outline-secondary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-6">
            @if(request('q'))
                <div class="text-end">
                    <span class="text-muted">Search results for: "{{ request('q') }}"</span>
                    <a href="{{ route('drugs.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                        Clear
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Drugs Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Drug Inventory</h5>
        </div>
        <div class="card-body">
            @if($drugs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Image</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Unit</th>
                                <th>Supplier</th>
                                <th>Stock</th>
                                <th>Buy Price</th>
                                <th>Sell Price</th>
                                <th>Status</th>
                                <th>Expiry</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($drugs as $drug)
                                <tr>
                                    <td>
                                        @if($drug->img)
                                            <img src="{{ asset($drug->img) }}" alt="{{ $drug->NmObat }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-pills text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $drug->KdObat }}</td>
                                    <td>{{ $drug->NmObat }}</td>
                                    <td>{{ $drug->Jenis }}</td>
                                    <td>{{ $drug->Satuan }}</td>
                                    <td>
                                        @if($drug->supplier)
                                            <small>{{ $drug->supplier->NmSupplier }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $drug->Stok <= 10 ? 'bg-warning text-dark' : ($drug->Stok <= 5 ? 'bg-danger' : 'bg-success') }}">
                                            {{ $drug->Stok }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($drug->HargaBeli, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $drug->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($drug->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($drug->TanggalKadaluarsa)
                                            @if($drug->TanggalKadaluarsa->isPast())
                                                <span class="badge bg-danger">Expired</span>
                                            @elseif($drug->TanggalKadaluarsa->diffInDays(now()) <= 30)
                                                <span class="badge bg-warning text-dark">{{ $drug->TanggalKadaluarsa->diffInDays(now()) }}d left</span>
                                            @else
                                                <span class="badge bg-success">{{ $drug->TanggalKadaluarsa->format('M Y') }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('drugs.show', $drug->KdObat) }}" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('drugs.edit', $drug->KdObat) }}" 
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('drugs.destroy', $drug->KdObat) }}" 
                                                  method="POST" 
                                                  style="display: inline-block;"
                                                  onsubmit="return confirm('Are you sure you want to delete this drug?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $drugs->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No drugs found</h5>
                    <p class="text-muted">
                        @if(request('q'))
                            No drugs match your search criteria
                        @else
                            Start by adding your first drug to inventory
                        @endif
                    </p>
                    @if(request('q'))
                        <a href="{{ route('drugs.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-list"></i> View All Drugs
                        </a>
                    @endif
                    <a href="{{ route('drugs.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Drug
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

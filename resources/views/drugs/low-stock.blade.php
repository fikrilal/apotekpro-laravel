@extends('layouts.admin')

@section('title', 'Low Stock Alert')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Low Stock Alert</h1>
            <p class="text-muted">Drugs with stock level ≤ {{ $lowStockThreshold ?? 10 }}</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('drugs.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-list"></i> All Drugs
            </a>
            <a href="{{ route('drugs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Drug
            </a>
        </div>
    </div>

    <!-- Low Stock Alert -->
    @if($drugs->count() > 0)
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Warning!</strong> {{ $drugs->count() }} drug(s) are running low on stock.
        </div>
    @endif

    <!-- Low Stock Drugs -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="card-title mb-0">
                <i class="fas fa-exclamation-triangle"></i>
                Low Stock Drugs
            </h5>
        </div>
        <div class="card-body">
            @if($drugs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Supplier</th>
                                <th>Current Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($drugs as $drug)
                                <tr class="{{ $drug->Stok <= 5 ? 'table-danger' : 'table-warning' }}">
                                    <td>{{ $drug->KdObat }}</td>
                                    <td>{{ $drug->NmObat }}</td>
                                    <td>{{ $drug->Jenis }}</td>
                                    <td>
                                        @if($drug->supplier)
                                            {{ $drug->supplier->NmSupplier }}
                                        @else
                                            <span class="text-muted">No supplier</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $drug->Stok <= 5 ? 'bg-danger' : 'bg-warning text-dark' }} fs-6">
                                            {{ $drug->Stok }} {{ $drug->Satuan }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $drug->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($drug->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('drugs.show', $drug->KdObat) }}" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('drugs.edit', $drug->KdObat) }}" 
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i> Restock
                                            </a>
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
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-success">All Good!</h5>
                    <p class="text-muted">No drugs are currently running low on stock</p>
                    <a href="{{ route('drugs.index') }}" class="btn btn-primary">
                        <i class="fas fa-list"></i> View All Drugs
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    @if($drugs->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Quick Actions</h6>
                        <p class="text-muted">Common actions for low stock management</p>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-info" disabled>
                                <i class="fas fa-file-export"></i> Export Report (Coming Soon)
                            </button>
                            <button type="button" class="btn btn-warning" disabled>
                                <i class="fas fa-envelope"></i> Email Alert (Coming Soon)
                            </button>
                            <a href="{{ route('drugs.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add New Drug
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Supplier Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Supplier Details</h1>
            <p class="text-muted">{{ $supplier->NmSupplier }}</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('suppliers.edit', $supplier->KdSupplier) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Suppliers
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Supplier Information -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Supplier Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Supplier Code:</strong></td>
                            <td>{{ $supplier->KdSupplier }}</td>
                        </tr>
                        <tr>
                            <td><strong>Name:</strong></td>
                            <td>{{ $supplier->NmSupplier }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong></td>
                            <td>{{ $supplier->Alamat }}</td>
                        </tr>
                        <tr>
                            <td><strong>City:</strong></td>
                            <td>{{ $supplier->Kota }}</td>
                        </tr>
                        <tr>
                            <td><strong>Phone:</strong></td>
                            <td>{{ $supplier->Telpon }}</td>
                        </tr>
                        <tr>
                            <td><strong>Created:</strong></td>
                            <td>{{ $supplier->created_at ? $supplier->created_at->format('M d, Y H:i') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Last Updated:</strong></td>
                            <td>{{ $supplier->updated_at ? $supplier->updated_at->format('M d, Y H:i') : 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Associated Drugs -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Associated Drugs</h5>
                </div>
                <div class="card-body">
                    @if($drugs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($drugs as $drug)
                                        <tr>
                                            <td>{{ $drug->KdObat }}</td>
                                            <td>{{ $drug->NmObat }}</td>
                                            <td>
                                                <span class="badge {{ $drug->Stok <= 10 ? 'bg-warning' : 'bg-success' }}">
                                                    {{ $drug->Stok }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $drug->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($drug->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination for drugs -->
                        @if($drugs->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $drugs->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-pills fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No drugs associated with this supplier</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Actions</h6>
                    <div class="btn-group" role="group">
                        <a href="{{ route('suppliers.edit', $supplier->KdSupplier) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Supplier
                        </a>
                        <a href="{{ route('drugs.index') }}?supplier={{ $supplier->KdSupplier }}" class="btn btn-info">
                            <i class="fas fa-pills"></i> View All Drugs
                        </a>
                        @if($drugs->count() == 0)
                            <form action="{{ route('suppliers.destroy', $supplier->KdSupplier) }}" 
                                  method="POST" 
                                  style="display: inline-block;"
                                  onsubmit="return confirm('Are you sure you want to delete this supplier?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Delete Supplier
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn btn-danger" disabled title="Cannot delete supplier with associated drugs">
                                <i class="fas fa-trash"></i> Cannot Delete (Has Drugs)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

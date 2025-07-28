@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Customer Details</h1>
            <p class="text-muted">{{ $customer->NmPelanggan }}</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('customers.edit', $customer->KdPelanggan) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Customers
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Customer Information -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Customer Code:</strong></td>
                            <td>{{ $customer->KdPelanggan }}</td>
                        </tr>
                        <tr>
                            <td><strong>Name:</strong></td>
                            <td>{{ $customer->NmPelanggan }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong></td>
                            <td>{{ $customer->Alamat }}</td>
                        </tr>
                        <tr>
                            <td><strong>City:</strong></td>
                            <td>{{ $customer->Kota }}</td>
                        </tr>
                        <tr>
                            <td><strong>Phone:</strong></td>
                            <td>{{ $customer->Telpon }}</td>
                        </tr>
                        <tr>
                            <td><strong>Created:</strong></td>
                            <td>{{ $customer->created_at ? $customer->created_at->format('M d, Y H:i') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Last Updated:</strong></td>
                            <td>{{ $customer->updated_at ? $customer->updated_at->format('M d, Y H:i') : 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sales History -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Sales History</h5>
                </div>
                <div class="card-body">
                    @if($customer->sales && $customer->sales->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Sale ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customer->sales->take(5) as $sale)
                                        <tr>
                                            <td>{{ $sale->KdPenjualan }}</td>
                                            <td>{{ $sale->created_at ? $sale->created_at->format('M d, Y') : 'N/A' }}</td>
                                            <td>-</td>
                                            <td>
                                                <span class="badge bg-success">
                                                    Completed
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($customer->sales->count() > 5)
                            <div class="text-center">
                                <small class="text-muted">Showing 5 of {{ $customer->sales->count() }} sales</small>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No sales history found</p>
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
                        <a href="{{ route('customers.edit', $customer->KdPelanggan) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Customer
                        </a>
                        <button type="button" class="btn btn-info" disabled>
                            <i class="fas fa-shopping-cart"></i> Create Sale (Coming Soon)
                        </button>
                        @if(!$customer->sales || $customer->sales->count() == 0)
                            <form action="{{ route('customers.destroy', $customer->KdPelanggan) }}" 
                                  method="POST" 
                                  style="display: inline-block;"
                                  onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Delete Customer
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn btn-danger" disabled title="Cannot delete customer with sales history">
                                <i class="fas fa-trash"></i> Cannot Delete (Has Sales)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

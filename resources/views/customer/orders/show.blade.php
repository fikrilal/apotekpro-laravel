@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Details</h5>
                <span class="badge bg-warning">Pending</span>
            </div>
            <div class="card-body">
                <!-- Order Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Order Information</h6>
                        <p class="mb-1"><strong>Order Number:</strong> {{ $sale->Nota }}</p>
                        <p class="mb-1"><strong>Order Date:</strong> {{ $sale->TglNota->format('F d, Y') }}</p>
                        <p class="mb-1"><strong>Customer:</strong> {{ $sale->customer->NmPelanggan ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Delivery Information</h6>
                        <p class="mb-1"><strong>Address:</strong> {{ $sale->customer->Alamat ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>City:</strong> {{ $sale->customer->Kota ?? 'N/A' }}</p>
                        @if(isset($sale->catatan) && $sale->catatan)
                            <p class="mb-1"><strong>Notes:</strong> {{ $sale->catatan }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Order Items -->
                <h6>Order Items</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Drug</th>
                                <th>Code</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->saleDetails as $detail)
                                <tr>
                                    <td>{{ $detail->drug->NmObat ?? 'N/A' }}</td>
                                    <td>{{ $detail->KdObat }}</td>
                                    <td>Rp {{ number_format($detail->drug->HargaJual ?? 0, 0, ',', '.') }}</td>
                                    <td>{{ $detail->Jumlah }}</td>
                                    <td>Rp {{ number_format($detail->Jumlah * ($detail->drug->HargaJual ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total:</th>
                                <th>Rp {{ number_format($sale->saleDetails->sum(function($detail) { 
                                    return $detail->Jumlah * ($detail->drug->HargaJual ?? 0); 
                                }), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Items:</span>
                    <span>{{ $sale->saleDetails->sum('Jumlah') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($sale->saleDetails->sum(function($detail) { 
                        return $detail->Jumlah * ($detail->drug->HargaJual ?? 0); 
                    }), 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping:</span>
                    <span class="text-success">Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="h6">Total:</span>
                    <span class="h6 text-primary">Rp {{ number_format($sale->saleDetails->sum(function($detail) { 
                        return $detail->Jumlah * ($detail->drug->HargaJual ?? 0); 
                    }), 0, ',', '.') }}</span>
                </div>
                
                <div class="mt-4">
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Your order is being processed. We'll contact you soon for delivery confirmation.
                        </small>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Orders
                    </a>
                    <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary">
                        <i class="fas fa-pills me-1"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

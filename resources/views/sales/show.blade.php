@extends('layouts.admin')

@section('title', 'Sale Transaction Details - ApotekPro')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">Sale Transaction Details</h1>
                    <p class="text-muted mb-0">Transaction #{{ $sale->Nota }}</p>
                </div>
                <div>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Sales
                    </a>
                    <a href="{{ route('sales.receipt', $sale->Nota) }}" 
                       class="btn btn-primary" 
                       target="_blank">
                        <i class="fas fa-print"></i> Print Receipt
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Transaction Information -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-info-circle"></i> Transaction Information
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Transaction Number:</strong></td>
                            <td>{{ $sale->Nota }}</td>
                        </tr>
                        <tr>
                            <td><strong>Date & Time:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($sale->TglNota)->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Amount:</strong></td>
                            <td><span class="badge bg-success fs-6">Rp {{ number_format($sale->Total ?? 0, 0, ',', '.') }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-user"></i> Customer Information
                    </h6>
                </div>
                <div class="card-body">
                    @if($sale->customer)
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Customer Code:</strong></td>
                                <td>{{ $sale->customer->KdPelanggan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td>{{ $sale->customer->NmPelanggan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Address:</strong></td>
                                <td>{{ $sale->customer->Alamat ?? 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Phone:</strong></td>
                                <td>{{ $sale->customer->NoTelp ?? 'Not specified' }}</td>
                            </tr>
                        </table>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-user-slash fa-2x mb-2"></i>
                            <p>Customer information not available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Items Sold -->
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-pills"></i> Items Sold
            </h6>
        </div>
        <div class="card-body">
            @if($sale->saleDetails->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Drug Code</th>
                                <th>Drug Name</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach($sale->saleDetails as $detail)
                                @php 
                                    $subtotal = $detail->Jumlah * $detail->HargaJual;
                                    $grandTotal += $subtotal;
                                @endphp
                                <tr>
                                    <td>
                                        <code>{{ $detail->KdObat }}</code>
                                    </td>
                                    <td>
                                        @if($detail->drug)
                                            <strong>{{ $detail->drug->NmObat }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $detail->drug->Satuan }}</small>
                                        @else
                                            <span class="text-muted">Drug information not available</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $detail->Jumlah }}</span>
                                    </td>
                                    <td>
                                        Rp {{ number_format($detail->HargaJual, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">Total Amount:</th>
                                <th>
                                    <span class="text-success fs-5">
                                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                    </span>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-pills fa-3x mb-3"></i>
                    <h5>No Items Found</h5>
                    <p>This sale transaction has no items.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                    <i class="fas fa-list"></i> Back to Sales List
                </a>
                <a href="{{ route('sales.receipt', $sale->Nota) }}" 
                   class="btn btn-primary" 
                   target="_blank">
                    <i class="fas fa-print"></i> Print Receipt
                </a>
                <form action="{{ route('sales.destroy', $sale->Nota) }}" 
                      method="POST" 
                      class="d-inline" 
                      onsubmit="return confirm('Are you sure you want to delete this sale transaction? This will restore the stock quantities.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Transaction
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

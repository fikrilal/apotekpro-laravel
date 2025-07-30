@extends('layouts.admin')

@section('title', 'Sales Transactions - ApotekPro')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">Sales Transactions</h1>
                    <p class="text-muted mb-0">Manage point-of-sale transactions</p>
                </div>
                <div>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Sale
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Sales Table -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-cash-register"></i> Sales Transactions
            </h6>
        </div>

        <div class="card-body">
            @if($sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Sale #</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $sale->Nota }}</strong>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($sale->TglNota)->format('d M Y') }}
                                        <br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($sale->TglNota)->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        @if($sale->customer)
                                            <strong>{{ $sale->customer->NmPelanggan }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $sale->customer->KdPelanggan }}</small>
                                        @else
                                            <span class="text-muted">Customer not found</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $sale->saleDetails->count() }} items</span>
                                    </td>
                                    <td>
                                        <strong class="text-success">Rp {{ number_format($sale->Total ?? 0, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('sales.show', $sale->Nota) }}" 
                                               class="btn btn-outline-primary" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('sales.receipt', $sale->Nota) }}" 
                                               class="btn btn-outline-info" 
                                               title="Print Receipt" 
                                               target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <form action="{{ route('sales.destroy', $sale->Nota) }}" 
                                                  method="POST" 
                                                  class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this sale? Stock will be restored.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        title="Delete Sale">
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
                <div class="d-flex justify-content-center mt-4">
                    {{ $sales->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-cash-register fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Sales Transactions Found</h5>
                    <p class="text-muted">Start by creating your first sale transaction.</p>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create First Sale
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

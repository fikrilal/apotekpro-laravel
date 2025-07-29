@extends('layouts.customer-app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-list me-2"></i>My Orders</h2>
            <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary">
                <i class="fas fa-pills me-1"></i>Continue Shopping
            </a>
        </div>
        
        @if($orders->count() > 0)
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>{{ $order->Nota }}</strong>
                                        </td>
                                        <td>{{ $order->TglNota->format('M d, Y') }}</td>
                                        <td>{{ $order->saleDetails->count() }} items</td>
                                        <td>
                                            <strong class="text-primary">
                                                Rp {{ number_format($order->saleDetails->sum(function($detail) { 
                                                    return $detail->Jumlah * $detail->drug->HargaJual; 
                                                }), 0, ',', '.') }}
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">Pending</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('customer.orders.show', $order->Nota) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>View Details
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                <h4>No orders yet</h4>
                <p class="text-muted">You haven't placed any orders yet. Start shopping to see your order history here.</p>
                <a href="{{ route('customer.catalog.index') }}" class="btn btn-primary">
                    <i class="fas fa-pills me-1"></i>Browse Catalog
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

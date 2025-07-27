@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    <!-- Info boxes -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-pills"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Medicines</span>
                    <span class="info-box-number">
                        {{ $stats['total_drugs'] ?? 0 }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Customers</span>
                    <span class="info-box-number">{{ $stats['total_customers'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-truck"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Suppliers</span>
                    <span class="info-box-number">{{ $stats['total_suppliers'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-cash-register"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Sales</span>
                    <span class="info-box-number">
                        {{ $stats['today_sales'] ?? 0 }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Welcome to ApotekPro
                    </h3>
                </div>
                <div class="card-body">
                    <p>Welcome to ApotekPro - Your comprehensive pharmacy management solution.</p>
                    <p>This dashboard provides an overview of your pharmacy operations including:</p>
                    <ul>
                        <li><strong>Medicine Inventory</strong> - Track your drug stock and manage expiry dates</li>
                        <li><strong>Customer Management</strong> - Maintain customer records and purchase history</li>
                        <li><strong>Supplier Relations</strong> - Manage supplier information and purchase orders</li>
                        <li><strong>Sales Tracking</strong> - Monitor daily sales and revenue</li>
                    </ul>
                    <p>Use the sidebar navigation to access different modules of the system.</p>
                    
                    @if(isset($lowStockDrugs) && $lowStockDrugs->count() > 0)
                        <div class="alert alert-warning mt-3">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> Low Stock Alert!</h5>
                            <p>{{ $lowStockDrugs->count() }} drugs are running low on stock.</p>
                            <ul>
                                @foreach($lowStockDrugs as $drug)
                                    <li>{{ $drug->NmObat }} - Stock: {{ $drug->Stok }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <!-- Controllers Testing Section -->
                    <div class="alert alert-success mt-3">
                        <h5><i class="icon fas fa-check"></i> Controllers Status</h5>
                        <p>All controllers have been successfully implemented:</p>
                        <ul>
                            <li><a href="{{ route('suppliers.index') }}" class="text-dark"><strong>Supplier Controller</strong></a> - Manage pharmacy suppliers</li>
                            <li><a href="{{ route('customers.index') }}" class="text-dark"><strong>Customer Controller</strong></a> - Manage customer database</li>
                            <li><a href="{{ route('drugs.index') }}" class="text-dark"><strong>Drug Controller</strong></a> - Manage medicine inventory</li>
                            <li><strong>Dashboard Controller</strong> - This page you're viewing now</li>
                        </ul>
                        <p class="mb-0"><em>Note: Views are coming next! Controllers are ready for testing.</em></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

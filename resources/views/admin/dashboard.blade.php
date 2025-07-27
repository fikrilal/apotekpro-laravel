@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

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
                    <span class="info-box-text">Total Drugs</span>
                    <span class="info-box-number">150</span>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Low Stock</span>
                    <span class="info-box-number">8</span>
                </div>
            </div>
        </div>
        
        <div class="clearfix hidden-md-up"></div>
        
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sales Today</span>
                    <span class="info-box-number">25</span>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Customers</span>
                    <span class="info-box-number">342</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sales Chart -->
        <section class="col-lg-7 connectedSortable">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Sales Overview
                    </h3>
                    <div class="card-tools">
                        <ul class="nav nav-pills ml-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="#revenue-chart" data-toggle="tab">Area</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#sales-chart" data-toggle="tab">Donut</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content p-0">
                        <div class="chart tab-pane active" id="revenue-chart" style="position: relative; height: 300px;">
                            <!-- Chart will be rendered here -->
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <p class="text-muted">Sales chart will be implemented here</p>
                            </div>
                        </div>
                        <div class="chart tab-pane" id="sales-chart" style="position: relative; height: 300px;">
                            <!-- Chart will be rendered here -->
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <p class="text-muted">Donut chart will be implemented here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recent Activity -->
        <section class="col-lg-5 connectedSortable">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Recent Activity
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li>
                            <span class="text-sm">
                                <i class="fas fa-pills text-info mr-1"></i>
                                New drug "Paracetamol 500mg" added to inventory
                            </span>
                            <span class="float-right text-muted text-sm">2 min ago</span>
                        </li>
                        <li class="mt-2">
                            <span class="text-sm">
                                <i class="fas fa-shopping-cart text-success mr-1"></i>
                                Sale completed - Invoice #INV-001
                            </span>
                            <span class="float-right text-muted text-sm">5 min ago</span>
                        </li>
                        <li class="mt-2">
                            <span class="text-sm">
                                <i class="fas fa-user text-warning mr-1"></i>
                                New customer "John Doe" registered
                            </span>
                            <span class="float-right text-muted text-sm">10 min ago</span>
                        </li>
                        <li class="mt-2">
                            <span class="text-sm">
                                <i class="fas fa-exclamation-triangle text-danger mr-1"></i>
                                Low stock alert for "Amoxicillin 250mg"
                            </span>
                            <span class="float-right text-muted text-sm">15 min ago</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Sales</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 150px;">
                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Invoice ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>INV-001</td>
                                <td>John Doe</td>
                                <td>{{ now()->format('d/m/Y H:i') }}</td>
                                <td>Rp 125,000</td>
                                <td><span class="badge badge-success">Completed</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>INV-002</td>
                                <td>Jane Smith</td>
                                <td>{{ now()->subHour()->format('d/m/Y H:i') }}</td>
                                <td>Rp 75,000</td>
                                <td><span class="badge badge-success">Completed</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>INV-003</td>
                                <td>Bob Johnson</td>
                                <td>{{ now()->subHours(2)->format('d/m/Y H:i') }}</td>
                                <td>Rp 250,000</td>
                                <td><span class="badge badge-warning">Pending</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

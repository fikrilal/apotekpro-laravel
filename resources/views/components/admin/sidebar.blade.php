<!-- Bootstrap Sidebar -->
<nav class="bg-dark sidebar" id="sidebarMenu" style="width: 250px;">
    <div class="position-sticky pt-3">
        <!-- Brand Logo -->
        <div class="sidebar-header p-3 border-bottom border-secondary">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-white text-decoration-none">
                <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="ApotekPro" class="rounded-circle me-2" width="32" height="32">
                <span class="fs-5 fw-bold">ApotekPro</span>
            </a>
        </div>

        <!-- User Panel -->
        <div class="user-panel p-3 border-bottom border-secondary">
            <div class="d-flex align-items-center text-white">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}" alt="User" class="rounded-circle me-2" width="32" height="32">
                <div class="flex-grow-1">
                    <div class="fw-semibold">Admin User</div>
                    <small class="text-muted">Administrator</small>
                </div>
            </div>
        </div>

        <!-- Search Form -->
        <div class="p-3 border-bottom border-secondary">
            <div class="input-group input-group-sm">
                <input type="search" class="form-control bg-dark border-secondary text-white" placeholder="Search menu..." aria-label="Search">
                <button class="btn btn-outline-secondary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav nav-pills flex-column mb-auto">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white {{ Request::routeIs('dashboard') ? 'active bg-primary' : '' }} d-flex align-items-center py-2 px-3">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>

            <!-- Inventory Management -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('drugs.*') ? 'active bg-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#inventorySubmenu" 
                   aria-expanded="{{ Request::routeIs('drugs.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-pills me-2"></i>
                    Inventory
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('drugs.*') ? 'show' : '' }}" id="inventorySubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('drugs.index') }}" class="nav-link text-light {{ Request::routeIs('drugs.index') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                All Drugs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('drugs.create') }}" class="nav-link text-light {{ Request::routeIs('drugs.create') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                Add Drug
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('drugs.low-stock') }}" class="nav-link text-light {{ Request::routeIs('drugs.low-stock') ? 'active bg-secondary' : '' }} py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Low Stock
                                @php
                                    $lowStockCount = \App\Models\Drug::active()->lowStock(10)->count();
                                @endphp
                                @if($lowStockCount > 0)
                                    <span class="badge bg-warning text-dark ms-auto">{{ $lowStockCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('drugs.expired') }}" class="nav-link text-light {{ Request::routeIs('drugs.expired') ? 'active bg-secondary' : '' }} py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Expired Drugs
                                @php
                                    $expiredCount = \App\Models\Drug::active()->expired()->count();
                                @endphp
                                @if($expiredCount > 0)
                                    <span class="badge bg-danger ms-auto">{{ $expiredCount }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Suppliers Management -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('suppliers.*') ? 'active bg-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#suppliersSubmenu" 
                   aria-expanded="{{ Request::routeIs('suppliers.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-truck me-2"></i>
                    Suppliers
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('suppliers.*') ? 'show' : '' }}" id="suppliersSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('suppliers.index') }}" class="nav-link text-light {{ Request::routeIs('suppliers.index') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                All Suppliers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('suppliers.create') }}" class="nav-link text-light {{ Request::routeIs('suppliers.create') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                Add Supplier
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Customers Management -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('customers.*') ? 'active bg-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#customersSubmenu" 
                   aria-expanded="{{ Request::routeIs('customers.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-users me-2"></i>
                    Customers
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('customers.*') ? 'show' : '' }}" id="customersSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('customers.index') }}" class="nav-link text-light {{ Request::routeIs('customers.index') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                All Customers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('customers.create') }}" class="nav-link text-light {{ Request::routeIs('customers.create') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                Add Customer
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Purchase Management -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('purchases.*') ? 'active bg-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#purchasesSubmenu" 
                   aria-expanded="{{ Request::routeIs('purchases.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Purchases
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('purchases.*') ? 'show' : '' }}" id="purchasesSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('purchases.index') }}" class="nav-link text-light {{ Request::routeIs('purchases.index') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                All Purchase Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('purchases.create') }}" class="nav-link text-light {{ Request::routeIs('purchases.create') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                New Purchase Order
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Purchase Analytics
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Sales Management -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#salesSubmenu" 
                   aria-expanded="false"
                   role="button">
                    <i class="fas fa-cash-register me-2"></i>
                    Sales
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse" id="salesSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                New Sale
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Sales History
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Daily Report
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Reports -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#reportsSubmenu" 
                   aria-expanded="false"
                   role="button">
                    <i class="fas fa-chart-pie me-2"></i>
                    Reports
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse" id="reportsSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Sales Report
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Inventory Report
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Financial Report
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Divider -->
            <hr class="my-3 text-secondary">
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
                <span>System</span>
            </h6>

            <!-- Settings -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#settingsSubmenu" 
                   aria-expanded="false"
                   role="button">
                    <i class="fas fa-cogs me-2"></i>
                    Settings
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse" id="settingsSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                General
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Users
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-light py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Backup
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>

        <!-- Logout -->
        <div class="border-top border-secondary pt-3 mt-3">
            <div class="nav-item">
                <a href="#" class="nav-link text-white d-flex align-items-center py-2 px-3" 
                   onclick="event.preventDefault(); if(confirm('Are you sure you want to logout?')) { alert('Logout functionality will be implemented with authentication system'); }">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

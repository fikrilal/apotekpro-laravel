<!-- Bootstrap Sidebar -->
<nav class="bg-dark sidebar" id="sidebarMenu" style="width: 250px;">
    <div class="position-sticky pt-3">
        <!-- Brand Logo -->
        <div class="sidebar-header p-3 border-bottom border-secondary">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-white text-decoration-none">
                <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="ApotekPro" class="rounded-circle me-2" width="32" height="32">
            </a>
        </div>

        <!-- User Panel -->
        <div class="user-panel p-3 border-bottom border-secondary">
            <div class="d-flex align-items-center text-white">
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ Auth::user()->name ?? 'User' }}</div>
                    <small class="text-muted">
                        @if(Auth::user()->role === 'admin')
                            Administrator
                        @elseif(Auth::user()->role === 'pharmacist')
                            Pharmacist
                        @elseif(Auth::user()->role === 'customer')
                            Customer
                        @else
                            User
                        @endif
                    </small>
                </div>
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

            <!-- Sales Management - Admin and Pharmacist -->
            @if(in_array(Auth::user()->role, ['admin', 'pharmacist']))
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('sales.*') ? 'active bg-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#salesSubmenu" 
                   aria-expanded="{{ Request::routeIs('sales.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-cash-register me-2"></i>
                    Sales
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('sales.*') ? 'show' : '' }}" id="salesSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('sales.index') }}" class="nav-link text-light {{ Request::routeIs('sales.index') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                All Sales
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('sales.create') }}" class="nav-link text-light {{ Request::routeIs('sales.create') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                New Sale
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            <!-- Suppliers Management - Admin Only -->
            @if(Auth::user()->role === 'admin')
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
            @endif

            <!-- Customers Management - Admin Only -->
            @if(Auth::user()->role === 'admin')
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
            @endif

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
                            <a href="{{ route('reports.sales') }}" class="nav-link text-light {{ Request::routeIs('reports.sales') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                Sales Report
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.inventory') }}" class="nav-link text-light {{ Request::routeIs('reports.inventory') ? 'active bg-secondary' : '' }} py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Inventory Report
                                <span class="badge bg-info ms-auto">Soon</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.financial') }}" class="nav-link text-light {{ Request::routeIs('reports.financial') ? 'active bg-secondary' : '' }} py-1 px-3 d-flex align-items-center">
                                <i class="fas fa-circle me-2 small"></i>
                                Financial Report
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
                <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="nav-link text-white d-flex align-items-center py-2 px-3" 
                   onclick="event.preventDefault(); if(confirm('Are you sure you want to logout?')) { document.getElementById('sidebar-logout-form').submit(); }">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

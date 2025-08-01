<!-- Modern White Sidebar -->
<nav class="bg-white sidebar border-end" id="sidebarMenu" style="width: 250px; box-shadow: 0 0 15px rgba(0,0,0,.1);">
    <div class="position-sticky pt-3">
        <!-- Brand Logo -->
        <div class="sidebar-header p-3 border-bottom">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="ApotekPro" class="rounded-circle me-2" width="32" height="32">
                <div>
                    <div class="fw-bold text-primary">ApotekPro</div>
                    <small class="text-muted">Management System</small>
                </div>
            </a>
        </div>

        <!-- User Panel -->
        <div class="user-panel p-3 border-bottom">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="fw-semibold text-dark">{{ Auth::user()->name ?? 'User' }}</div>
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
        <ul class="nav flex-column mb-auto mt-3">
            <!-- Dashboard -->
            <li class="nav-item mb-1">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ Request::routeIs('dashboard') ? 'sidebar-link-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2">
                    <i class="fas fa-tachometer-alt me-3 sidebar-icon text-primary {{ Request::routeIs('dashboard') ? 'sidebar-icon-active' : '' }}"></i>
                    Dashboard
                </a>
            </li>

            <!-- Inventory Management -->
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('drugs.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#inventorySubmenu" 
                   aria-expanded="{{ Request::routeIs('drugs.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-pills me-3 sidebar-icon text-success"></i>
                    Inventory
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('drugs.*') ? 'show' : '' }}" id="inventorySubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('drugs.index') }}" class="sidebar-sublink {{ Request::routeIs('drugs.index') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                All Drugs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('drugs.create') }}" class="sidebar-sublink {{ Request::routeIs('drugs.create') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                Add Drug
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('drugs.low-stock') }}" class="sidebar-sublink {{ Request::routeIs('drugs.low-stock') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small d-flex align-items-center">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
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
                            <a href="{{ route('drugs.expired') }}" class="sidebar-sublink {{ Request::routeIs('drugs.expired') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small d-flex align-items-center">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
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
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('sales.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#salesSubmenu" 
                   aria-expanded="{{ Request::routeIs('sales.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-cash-register me-3 sidebar-icon text-info"></i>
                    Sales
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('sales.*') ? 'show' : '' }}" id="salesSubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('sales.index') }}" class="sidebar-sublink {{ Request::routeIs('sales.index') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                All Sales
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('sales.create') }}" class="sidebar-sublink {{ Request::routeIs('sales.create') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                New Sale
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            <!-- Suppliers Management - Admin Only -->
            @if(Auth::user()->role === 'admin')
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('suppliers.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#suppliersSubmenu" 
                   aria-expanded="{{ Request::routeIs('suppliers.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-truck me-3 sidebar-icon text-warning"></i>
                    Suppliers
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('suppliers.*') ? 'show' : '' }}" id="suppliersSubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('suppliers.index') }}" class="sidebar-sublink {{ Request::routeIs('suppliers.index') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                All Suppliers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('suppliers.create') }}" class="sidebar-sublink {{ Request::routeIs('suppliers.create') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                Add Supplier
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            <!-- Customers Management - Admin Only -->
            @if(Auth::user()->role === 'admin')
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('customers.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#customersSubmenu" 
                   aria-expanded="{{ Request::routeIs('customers.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-users me-3 sidebar-icon text-secondary"></i>
                    Customers
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('customers.*') ? 'show' : '' }}" id="customersSubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('customers.index') }}" class="sidebar-sublink {{ Request::routeIs('customers.index') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                All Customers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('customers.create') }}" class="sidebar-sublink {{ Request::routeIs('customers.create') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                Add Customer
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            <!-- Apoteker Management - Admin Only -->
            @if(Auth::user()->role === 'admin')
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('apoteker.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#apotekerSubmenu" 
                   aria-expanded="{{ Request::routeIs('apoteker.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-user-md me-3 sidebar-icon text-info"></i>
                    Apoteker
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('apoteker.*') ? 'show' : '' }}" id="apotekerSubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('apoteker.index') }}" class="sidebar-sublink {{ Request::routeIs('apoteker.index') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                All Apoteker
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('apoteker.create') }}" class="sidebar-sublink {{ Request::routeIs('apoteker.create') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                Add Apoteker
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            <!-- Purchase Management -->
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('purchases.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#purchasesSubmenu" 
                   aria-expanded="{{ Request::routeIs('purchases.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-shopping-cart me-3 sidebar-icon text-danger"></i>
                    Purchases
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('purchases.*') ? 'show' : '' }}" id="purchasesSubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('purchases.index') }}" class="sidebar-sublink {{ Request::routeIs('purchases.index') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                All Purchase Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('purchases.create') }}" class="sidebar-sublink {{ Request::routeIs('purchases.create') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-circle me-2" style="font-size: 6px;"></i>
                                New Purchase Order
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Sales Report -->
            <li class="nav-item mb-1">
                <a href="{{ route('reports.sales') }}" class="sidebar-link {{ Request::routeIs('reports.sales') ? 'sidebar-link-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2">
                    <i class="fas fa-chart-line me-3 sidebar-icon text-success {{ Request::routeIs('reports.sales') ? 'sidebar-icon-active' : '' }}"></i>
                    Sales Report
                </a>
            </li>
        </ul>

        <!-- Logout -->
        <div class="border-top pt-3 mt-auto">
            <div class="nav-item">
                <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="sidebar-logout d-flex align-items-center py-2 px-3 rounded mx-2" 
                   onclick="event.preventDefault(); if(confirm('Are you sure you want to logout?')) { document.getElementById('sidebar-logout-form').submit(); }">
                    <i class="fas fa-sign-out-alt me-3"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
/* SIDEBAR LINK STYLES - PARENT MENU ITEMS */
.sidebar-link {
    display: flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    margin: 0 0.5rem;
    border-radius: 0.375rem;
    text-decoration: none;
    font-weight: 500;
    color: #212529 !important; /* DARK TEXT - NEVER WHITE */
    transition: all 0.15s ease-in-out;
    border: none;
    background: transparent;
}

.sidebar-link:hover {
    background-color: #f8f9fa !important;
    color: #000000 !important; /* EVEN DARKER ON HOVER */
    transform: translateX(2px);
    text-decoration: none;
}

/* ACTIVE SINGLE PAGE (like Dashboard, Sales Report) */
.sidebar-link-active {
    background-color: #0d6efd !important;
    color: #ffffff !important; /* WHITE TEXT ONLY FOR ACTIVE SINGLE ITEMS */
    box-shadow: 0 2px 4px rgba(13, 110, 253, 0.15);
}

.sidebar-link-active:hover {
    background-color: #0b5ed7 !important;
    color: #ffffff !important; /* KEEP WHITE ON HOVER FOR ACTIVE */
    transform: translateX(2px);
}

/* SECTION ACTIVE (parent of expanded submenu) */
.sidebar-link-section-active {
    background-color: #e3f2fd !important; /* LIGHT BLUE BACKGROUND */
    color: #212529 !important; /* KEEP DARK TEXT EVEN WHEN SECTION IS ACTIVE */
    font-weight: 600;
}

.sidebar-link-section-active:hover {
    background-color: #bbdefb !important;
    color: #000000 !important; /* STILL DARK TEXT ON HOVER */
}

/* SIDEBAR ICONS */
.sidebar-icon {
    width: 18px;
    text-align: center;
    margin-right: 0.75rem;
}

.sidebar-icon-active {
    color: #ffffff !important; /* WHITE ICON ONLY FOR ACTIVE SINGLE ITEMS */
}

/* SUBMENU LINKS */
.sidebar-sublink {
    display: flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    margin: 0 0.5rem;
    border-radius: 0.375rem;
    text-decoration: none;
    font-weight: 400;
    font-size: 0.875rem;
    color: #6c757d !important; /* MUTED GRAY FOR SUBMENUS */
    transition: all 0.15s ease-in-out;
}

.sidebar-sublink:hover {
    background-color: #f8f9fa !important;
    color: #495057 !important; /* DARKER GRAY ON HOVER */
    text-decoration: none;
}

.sidebar-sublink-active {
    background-color: #0d6efd !important;
    color: #ffffff !important; /* WHITE TEXT FOR ACTIVE SUBMENU ITEMS */
    box-shadow: 0 2px 4px rgba(13, 110, 253, 0.15);
}

.sidebar-sublink-active:hover {
    background-color: #0b5ed7 !important;
    color: #ffffff !important;
}

/* LOGOUT LINK */
.sidebar-logout {
    display: flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    margin: 0 0.5rem;
    border-radius: 0.375rem;
    text-decoration: none;
    font-weight: 500;
    color: #dc3545 !important; /* RED TEXT FOR LOGOUT */
    transition: all 0.15s ease-in-out;
}

.sidebar-logout:hover {
    background-color: #f8d7da !important;
    color: #721c24 !important; /* DARKER RED ON HOVER */
    text-decoration: none;
}

/* GENERAL SIDEBAR STYLES */
.sidebar {
    min-height: 100vh;
}

/* REMOVE ANY CONFLICTING BOOTSTRAP STYLES */
.sidebar .nav-link {
    color: inherit !important;
}
</style>
<!-- Modern Customer Sidebar -->
<nav class="bg-white sidebar border-end" id="customerSidebarMenu" style="width: 250px; min-height: 100vh; box-shadow: 0 0 15px rgba(0,0,0,.1);">
    <div class="position-sticky pt-3">
        <!-- Brand Logo -->
        <div class="sidebar-header p-3 border-bottom">
            <a href="{{ route('customer.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="ApotekPro" class="rounded-circle me-2" width="32" height="32">
                <div>
                    <div class="fw-bold text-primary">ApotekPro</div>
                    <small class="text-muted">Customer Portal</small>
                </div>
            </a>
        </div>

        <!-- User Panel -->
        <div class="user-panel p-3 border-bottom">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="fw-semibold text-dark">{{ Auth::user()->name ?? 'Customer' }}</div>
                    <small class="text-muted">Customer Account</small>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column mb-auto mt-3">
            <!-- Dashboard -->
            <li class="nav-item mb-1">
                <a href="{{ route('customer.dashboard') }}" class="sidebar-link {{ Request::routeIs('customer.dashboard') ? 'sidebar-link-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2">
                    <i class="fas fa-home me-3 sidebar-icon text-primary {{ Request::routeIs('customer.dashboard') ? 'sidebar-icon-active' : '' }}"></i>
                    Dashboard
                </a>
            </li>

            <!-- Catalog -->
            <li class="nav-item mb-1">
                <a href="{{ route('customer.catalog.index') }}" class="sidebar-link {{ Request::routeIs('customer.catalog.*') ? 'sidebar-link-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2">
                    <i class="fas fa-pills me-3 sidebar-icon text-success {{ Request::routeIs('customer.catalog.*') ? 'sidebar-icon-active' : '' }}"></i>
                    Browse Catalog
                </a>
            </li>

            <!-- Shopping Cart -->
            <li class="nav-item mb-1">
                <a href="{{ route('customer.cart.index') }}" class="sidebar-link {{ Request::routeIs('customer.cart.*') ? 'sidebar-link-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2 position-relative">
                    <i class="fas fa-shopping-cart me-3 sidebar-icon text-info {{ Request::routeIs('customer.cart.*') ? 'sidebar-icon-active' : '' }}"></i>
                    Shopping Cart
                    @php
                        $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('qty');
                    @endphp
                    @if($cartCount > 0)
                        <span class="badge bg-warning text-dark ms-auto">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </li>

            <!-- My Orders -->
            <li class="nav-item mb-1">
                <a href="{{ route('customer.orders.index') }}" class="sidebar-link {{ Request::routeIs('customer.orders.*') ? 'sidebar-link-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2">
                    <i class="fas fa-list me-3 sidebar-icon text-warning {{ Request::routeIs('customer.orders.*') ? 'sidebar-icon-active' : '' }}"></i>
                    My Orders
                </a>
            </li>

            <!-- Account -->
            <li class="nav-item mb-1">
                <a class="sidebar-link {{ Request::routeIs('profile.*') ? 'sidebar-link-section-active' : '' }} d-flex align-items-center py-2 px-3 rounded mx-2" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#accountSubmenu" 
                   aria-expanded="{{ Request::routeIs('profile.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-user-cog me-3 sidebar-icon text-secondary"></i>
                    Account
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('profile.*') ? 'show' : '' }}" id="accountSubmenu">
                    <ul class="nav flex-column ms-4 mt-1">
                        <li class="nav-item">
                            <a href="{{ route('profile.information') }}" class="sidebar-sublink {{ Request::routeIs('profile.information') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-user me-2" style="font-size: 10px;"></i>
                                Profile Information
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('profile.password') }}" class="sidebar-sublink {{ Request::routeIs('profile.password') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-key me-2" style="font-size: 10px;"></i>
                                Change Password
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('profile.delete') }}" class="sidebar-sublink {{ Request::routeIs('profile.delete') ? 'sidebar-sublink-active' : '' }} py-2 px-3 rounded mx-2 small">
                                <i class="fas fa-trash me-2" style="font-size: 10px;"></i>
                                Delete Account
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>

        <!-- Logout -->
        <div class="border-top pt-3 mt-auto">
            <div class="nav-item">
                <form id="customer-sidebar-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="sidebar-logout d-flex align-items-center py-2 px-3 rounded mx-2" 
                   onclick="event.preventDefault(); if(confirm('Are you sure you want to logout?')) { document.getElementById('customer-sidebar-logout-form').submit(); }">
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

/* ACTIVE SINGLE PAGE (like Dashboard, Browse Catalog, Shopping Cart, My Orders) */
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
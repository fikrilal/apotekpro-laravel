<!-- Customer Sidebar -->
<nav class="bg-primary sidebar" id="customerSidebarMenu" style="width: 250px; min-height: 100vh;">
    <div class="position-sticky pt-3">
        <!-- Brand Logo -->
        <div class="sidebar-header p-3 border-bottom border-light">
            <a href="{{ route('customer.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none">
                <i class="fas fa-pills fa-2x me-2"></i>
                <div>
                    <h5 class="mb-0">ApotekPro</h5>
                    <small class="text-light">Customer Portal</small>
                </div>
            </a>
        </div>

        <!-- User Panel -->
        <div class="user-panel p-3 border-bottom border-light">
            <div class="d-flex align-items-center text-white">
                <i class="fas fa-user-circle fa-2x me-3 text-light"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ Auth::user()->name ?? 'User' }}</div>
                    <small class="text-light">Customer</small>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav nav-pills flex-column mb-auto">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('customer.dashboard') }}" class="nav-link text-white {{ Request::routeIs('customer.dashboard') ? 'active bg-light text-primary' : '' }} d-flex align-items-center py-2 px-3">
                    <i class="fas fa-home me-2"></i>
                    Dashboard
                </a>
            </li>

            <!-- Catalog -->
            <li class="nav-item">
                <a href="{{ route('customer.catalog.index') }}" class="nav-link text-white {{ Request::routeIs('customer.catalog.*') ? 'active bg-light text-primary' : '' }} d-flex align-items-center py-2 px-3">
                    <i class="fas fa-pills me-2"></i>
                    Browse Catalog
                </a>
            </li>

            <!-- Shopping Cart -->
            <li class="nav-item">
                <a href="{{ route('customer.cart.index') }}" class="nav-link text-white {{ Request::routeIs('customer.cart.*') ? 'active bg-light text-primary' : '' }} d-flex align-items-center py-2 px-3 position-relative">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Shopping Cart
                    @php
                        $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('qty');
                    @endphp
                    @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </li>

            <!-- My Orders -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('customer.orders.*') ? 'active bg-light text-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#ordersSubmenu" 
                   aria-expanded="{{ Request::routeIs('customer.orders.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-list me-2"></i>
                    My Orders
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('customer.orders.*') ? 'show' : '' }}" id="ordersSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('customer.orders.index') }}" class="nav-link text-light {{ Request::routeIs('customer.orders.index') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                All Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('customer.orders.checkout') }}" class="nav-link text-light {{ Request::routeIs('customer.orders.checkout') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                Checkout
                                @if($cartCount > 0)
                                    <span class="badge bg-warning text-dark ms-auto">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Account -->
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center py-2 px-3 {{ Request::routeIs('profile.*') ? 'active bg-light text-primary' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#accountSubmenu" 
                   aria-expanded="{{ Request::routeIs('profile.*') ? 'true' : 'false' }}"
                   role="button">
                    <i class="fas fa-user-cog me-2"></i>
                    Account
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ Request::routeIs('profile.*') ? 'show' : '' }}" id="accountSubmenu">
                    <ul class="nav nav-pills flex-column ms-3">
                        <li class="nav-item">
                            <a href="{{ route('profile.edit') }}" class="nav-link text-light {{ Request::routeIs('profile.edit') ? 'active bg-secondary' : '' }} py-1 px-3">
                                <i class="fas fa-circle me-2 small"></i>
                                Profile Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Quick Search -->
            <li class="nav-item mt-3">
                <div class="px-3">
                    <form action="{{ route('customer.catalog.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm me-1" 
                               placeholder="Search drugs..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-light btn-sm">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </li>
        </ul>

        <!-- Logout -->
        <div class="border-top border-light pt-3 mt-3">
            <div class="nav-item">
                <form id="customer-sidebar-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="nav-link text-white d-flex align-items-center py-2 px-3" 
                   onclick="event.preventDefault(); if(confirm('Are you sure you want to logout?')) { document.getElementById('customer-sidebar-logout-form').submit(); }">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

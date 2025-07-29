<!-- Bootstrap Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm top-navbar">
    <div class="container-fluid">
        <!-- Brand/Logo for mobile -->
        <a class="navbar-brand d-md-none" href="{{ route('dashboard') }}">
            <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="ApotekPro" width="24" height="24" class="me-2">
            ApotekPro
        </a>

        <!-- Mobile sidebar toggle -->
        <button class="navbar-toggler border-0 d-md-none" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Quick navigation links -->
        <ul class="navbar-nav me-auto d-none d-sm-flex">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="fas fa-home me-1"></i>Home
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('drugs.index') }}" class="nav-link">
                    <i class="fas fa-pills me-1"></i>Inventory
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('purchases.index') }}" class="nav-link">
                    <i class="fas fa-shopping-cart me-1"></i>Purchases
                </a>
            </li>
        </ul>

        <!-- Right side navbar -->
        <ul class="navbar-nav ms-auto">
            <!-- Quick Add Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="quickAddDropdown" role="button" 
                   data-bs-toggle="dropdown" aria-expanded="false" title="Quick Add">
                    <i class="fas fa-plus"></i>
                    <span class="d-none d-lg-inline ms-1">Quick Add</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><h6 class="dropdown-header">Quick Add</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('drugs.create') }}">
                            <i class="fas fa-pills me-2 text-primary"></i>Add Drug
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('suppliers.create') }}">
                            <i class="fas fa-truck me-2 text-success"></i>Add Supplier
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('purchases.create') }}">
                            <i class="fas fa-shopping-cart me-2 text-warning"></i>New Purchase Order
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('customers.create') }}">
                            <i class="fas fa-users me-2 text-info"></i>Add Customer
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Notifications Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle position-relative" href="#" id="notificationsDropdown" 
                   role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                    <i class="far fa-bell"></i>
                    @php
                        $lowStockCount = \App\Models\Drug::active()->lowStock(10)->count();
                        $expiredCount = \App\Models\Drug::active()->expired()->count();
                        $totalNotifications = $lowStockCount + $expiredCount;
                    @endphp
                    @if($totalNotifications > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                            {{ $totalNotifications }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                    <li><h6 class="dropdown-header">{{ $totalNotifications }} Notifications</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    @if($lowStockCount > 0)
                        <li>
                            <a class="dropdown-item d-flex justify-content-between align-items-center" 
                               href="{{ route('drugs.low-stock') }}">
                                <div>
                                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                    Low stock alert
                                </div>
                                <span class="badge bg-warning text-dark">{{ $lowStockCount }}</span>
                            </a>
                        </li>
                    @endif
                    @if($expiredCount > 0)
                        <li>
                            <a class="dropdown-item d-flex justify-content-between align-items-center" 
                               href="{{ route('drugs.expired') }}">
                                <div>
                                    <i class="fas fa-calendar-times text-danger me-2"></i>
                                    Expired drugs
                                </div>
                                <span class="badge bg-danger">{{ $expiredCount }}</span>
                            </a>
                        </li>
                    @endif
                    @if($totalNotifications === 0)
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-check text-success me-2"></i>All clear!
                            </a>
                        </li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center" href="#">View All</a></li>
                </ul>
            </li>

            <!-- User Menu -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" 
                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('dist/img/user2-160x160.jpg') }}" alt="User" 
                         class="rounded-circle me-2" width="24" height="24">
                    <span class="d-none d-lg-inline">Admin</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <h6 class="dropdown-header d-flex justify-content-between align-items-center">
                            <strong>Admin User</strong>
                            <span class="badge bg-success">Online</span>
                        </h6>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="showProfileModal()">
                            <i class="fas fa-user me-2"></i>Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="showSettingsModal()">
                            <i class="fas fa-cogs me-2"></i>Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                            @csrf
                        </form>
                        <a class="dropdown-item text-danger" href="#" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Fullscreen Toggle -->
            <li class="nav-item">
                <button class="btn btn-link nav-link border-0" onclick="toggleFullscreen()" title="Toggle Fullscreen">
                    <i class="fas fa-expand-arrows-alt"></i>
                </button>
            </li>
        </ul>
    </div>
</nav>

<script>
    // Toggle fullscreen functionality
    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }

    // Logout confirmation and form submission
    function confirmLogout() {
        if (confirm('Are you sure you want to logout?')) {
            document.getElementById('logout-form').submit();
        }
    }

    // Profile modal placeholder (for future implementation)
    function showProfileModal() {
        alert('Profile management will be available in the next update!');
    }

    // Settings modal placeholder (for future implementation)
    function showSettingsModal() {
        alert('Settings panel will be available in the next update!');
    }

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
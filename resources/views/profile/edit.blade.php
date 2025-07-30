@extends('layouts.admin')

@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profile Settings</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Profile Navigation Sidebar -->
        <div class="col-lg-3 col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <!-- User Profile Header -->
                    <div class="text-center p-4 border-bottom bg-gradient-primary text-white">
                        <div class="mb-3">
                            <div class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px;">
                                <i class="fas fa-user fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title mb-1 text-white">{{ $user->name }}</h5>
                        <p class="mb-2 text-white-50">{{ $user->email }}</p>
                        <span class="badge bg-white text-primary px-3 py-1">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <!-- Profile Navigation Menu -->
                    <div class="profile-menu">
                        <!-- Account Section -->
                        <div class="menu-section">
                            <div class="menu-section-header">
                                <i class="fas fa-user-cog me-2 text-primary"></i>
                                <span class="fw-semibold">Account</span>
                            </div>
                            <div class="menu-section-items">
                                <a href="#profile-info" class="menu-item active" data-section="profile-info">
                                    <i class="fas fa-id-card me-2"></i>
                                    <span>Profile Information</span>
                                </a>
                                <a href="#account-settings" class="menu-item" data-section="account-settings">
                                    <i class="fas fa-cogs me-2"></i>
                                    <span>Account Settings</span>
                                </a>
                            </div>
                        </div>

                        <!-- Security Section -->
                        <div class="menu-section">
                            <div class="menu-section-header">
                                <i class="fas fa-shield-alt me-2 text-warning"></i>
                                <span class="fw-semibold">Security</span>
                            </div>
                            <div class="menu-section-items">
                                <a href="#password" class="menu-item" data-section="password">
                                    <i class="fas fa-key me-2"></i>
                                    <span>Change Password</span>
                                </a>
                                <a href="#security-log" class="menu-item" data-section="security-log">
                                    <i class="fas fa-history me-2"></i>
                                    <span>Security Log</span>
                                </a>
                            </div>
                        </div>

                        <!-- Analytics Section -->
                        <div class="menu-section">
                            <div class="menu-section-header">
                                <i class="fas fa-chart-line me-2 text-info"></i>
                                <span class="fw-semibold">Analytics</span>
                            </div>
                            <div class="menu-section-items">
                                <a href="#activity-overview" class="menu-item" data-section="activity-overview">
                                    <i class="fas fa-chart-bar me-2"></i>
                                    <span>Activity Overview</span>
                                </a>
                                <a href="#usage-stats" class="menu-item" data-section="usage-stats">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    <span>Usage Statistics</span>
                                </a>
                            </div>
                        </div>

                        <!-- Preferences Section -->
                        <div class="menu-section">
                            <div class="menu-section-header">
                                <i class="fas fa-sliders-h me-2 text-secondary"></i>
                                <span class="fw-semibold">Preferences</span>
                            </div>
                            <div class="menu-section-items">
                                <a href="#appearance" class="menu-item" data-section="appearance">
                                    <i class="fas fa-palette me-2"></i>
                                    <span>Appearance</span>
                                </a>
                                <a href="#notifications" class="menu-item" data-section="notifications">
                                    <i class="fas fa-bell me-2"></i>
                                    <span>Notifications</span>
                                </a>
                            </div>
                        </div>

                        <!-- System Section -->
                        <div class="menu-section">
                            <div class="menu-section-header">
                                <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                                <span class="fw-semibold">System</span>
                            </div>
                            <div class="menu-section-items">
                                <a href="#danger-zone" class="menu-item" data-section="danger-zone">
                                    <i class="fas fa-trash-alt me-2"></i>
                                    <span>Delete Account</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9 col-md-8">
            <!-- Profile Information Section -->
            <div class="profile-section" id="profile-info">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="card-title mb-1">Profile Information</h4>
                                    <p class="text-muted mb-0 small">Update your account's profile information and email address</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Success!</strong> Your profile has been updated successfully.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Account Settings Section -->
            <div class="profile-section" id="account-settings" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-cogs"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Account Settings</h4>
                                <p class="text-muted mb-0 small">Manage your general account settings and preferences</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                                        <h6 class="card-title">Account Status</h6>
                                        <span class="badge bg-success">Active</span>
                                        <p class="text-muted small mt-2">Your account is active and fully functional</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <i class="fas fa-shield-check fa-3x text-primary mb-3"></i>
                                        <h6 class="card-title">Email Verification</h6>
                                        <span class="badge bg-{{ $user->hasVerifiedEmail() ? 'success' : 'warning' }}">
                                            {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}
                                        </span>
                                        <p class="text-muted small mt-2">Email verification status</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <h6 class="fw-bold mb-3">Account Details</h6>
                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold"><i class="fas fa-user me-2 text-primary"></i>Full Name</td>
                                                <td>{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold"><i class="fas fa-envelope me-2 text-info"></i>Email Address</td>
                                                <td>{{ $user->email }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold"><i class="fas fa-user-tag me-2 text-success"></i>Role</td>
                                                <td>{{ ucfirst($user->role) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold"><i class="fas fa-calendar-plus me-2 text-warning"></i>Member Since</td>
                                                <td>{{ $user->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold"><i class="fas fa-clock me-2 text-secondary"></i>Last Updated</td>
                                                <td>{{ $user->updated_at->diffForHumans() }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password Section -->
            <div class="profile-section" id="password" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-key"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Change Password</h4>
                                <p class="text-muted mb-0 small">Update your password to keep your account secure</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Success!</strong> Your password has been updated successfully.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Security Log Section -->
            <div class="profile-section" id="security-log" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-history"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Security Log</h4>
                                <p class="text-muted mb-0 small">Review your recent account security activities</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Security Overview -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-key fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-1">Password</h6>
                                    <small class="text-muted">Last changed {{ $user->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-envelope-check fa-2x text-success mb-2"></i>
                                    <h6 class="mb-1">Email Verification</h6>
                                    <small class="text-{{ $user->hasVerifiedEmail() ? 'success' : 'warning' }}">
                                        {{ $user->hasVerifiedEmail() ? 'Verified' : 'Not Verified' }}
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                    <h6 class="mb-1">Last Activity</h6>
                                    <small class="text-muted">{{ $user->updated_at->format('M d, Y H:i') }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Coming Soon!</strong> Detailed security logs and activity monitoring will be available in future updates.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Overview Section -->
            <div class="profile-section" id="activity-overview" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Activity Overview</h4>
                                <p class="text-muted mb-0 small">Overview of your account activity and engagement</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-calendar-alt fa-2x"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="card-title text-white mb-1">Account Age</h6>
                                                <h4 class="mb-0">{{ $user->created_at->diffForHumans(null, true) }}</h4>
                                                <small class="text-white-50">Since {{ $user->created_at->format('F Y') }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-user-check fa-2x"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="card-title text-white mb-1">Status</h6>
                                                <h4 class="mb-0">Active</h4>
                                                <small class="text-white-50">Full access granted</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Coming Soon!</strong> Detailed activity analytics and usage statistics will be available in future updates.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Usage Statistics Section -->
            <div class="profile-section" id="usage-stats" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Usage Statistics</h4>
                                <p class="text-muted mb-0 small">Detailed statistics about your system usage</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Property</th>
                                                <th>Value</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><i class="fas fa-envelope me-2 text-info"></i>Email Address</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $user->hasVerifiedEmail() ? 'success' : 'warning' }}">
                                                        {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><i class="fas fa-user-tag me-2 text-primary"></i>Role</td>
                                                <td>{{ ucfirst($user->role) }}</td>
                                                <td><span class="badge bg-info">Active</span></td>
                                            </tr>
                                            <tr>
                                                <td><i class="fas fa-clock me-2 text-secondary"></i>Created</td>
                                                <td>{{ $user->created_at->format('F d, Y \\a\\t H:i') }}</td>
                                                <td><span class="badge bg-light text-dark">{{ $user->created_at->diffForHumans() }}</span></td>
                                            </tr>
                                            <tr>
                                                <td><i class="fas fa-edit me-2 text-warning"></i>Last Updated</td>
                                                <td>{{ $user->updated_at->format('F d, Y \\a\\t H:i') }}</td>
                                                <td><span class="badge bg-light text-dark">{{ $user->updated_at->diffForHumans() }}</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Coming Soon!</strong> Advanced usage analytics and performance metrics will be available in future updates.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appearance Section -->
            <div class="profile-section" id="appearance" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-palette"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Appearance Settings</h4>
                                <p class="text-muted mb-0 small">Customize the look and feel of your interface</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-palette me-2 text-primary"></i>Theme Settings
                                </h6>
                                <div class="mb-3">
                                    <label class="form-label">Theme</label>
                                    <select class="form-select" disabled>
                                        <option>Light (Default)</option>
                                        <option>Dark</option>
                                        <option>Auto</option>
                                    </select>
                                    <div class="form-text">Theme selection coming soon</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Language</label>
                                    <select class="form-select" disabled>
                                        <option>English (Default)</option>
                                        <option>Indonesian</option>
                                    </select>
                                    <div class="form-text">Multi-language support coming soon</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-desktop me-2 text-info"></i>Display Options
                                </h6>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="compactMode" disabled>
                                    <label class="form-check-label" for="compactMode">
                                        Compact Mode
                                    </label>
                                    <div class="form-text">Reduce spacing for more content</div>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="animationsEnabled" checked disabled>
                                    <label class="form-check-label" for="animationsEnabled">
                                        Enable Animations
                                    </label>
                                    <div class="form-text">Smooth transitions and effects</div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Coming Soon!</strong> Advanced appearance customization options will be available in future updates.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="profile-section" id="notifications" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-bell"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Notification Settings</h4>
                                <p class="text-muted mb-0 small">Manage how you receive notifications and alerts</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Email Notifications
                                </h6>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked disabled>
                                    <label class="form-check-label" for="emailNotifications">
                                        System Notifications
                                    </label>
                                    <div class="form-text">Important system updates and alerts</div>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="marketingEmails" disabled>
                                    <label class="form-check-label" for="marketingEmails">
                                        Marketing Emails
                                    </label>
                                    <div class="form-text">Product updates and newsletters</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-desktop me-2 text-info"></i>Browser Notifications
                                </h6>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="browserNotifications" disabled>
                                    <label class="form-check-label" for="browserNotifications">
                                        Push Notifications
                                    </label>
                                    <div class="form-text">Real-time browser notifications</div>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="soundNotifications" disabled>
                                    <label class="form-check-label" for="soundNotifications">
                                        Sound Alerts
                                    </label>
                                    <div class="form-text">Audio notifications for important events</div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Coming Soon!</strong> Advanced notification management and customization options will be available in future updates.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone Section -->
            <div class="profile-section" id="danger-zone" style="display: none;">
                <div class="card border-danger shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1 text-white">Danger Zone</h4>
                                <p class="mb-0 text-white-50">Irreversible and destructive actions</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning!</strong> Actions in this section are permanent and cannot be undone. 
                            Please proceed with caution.
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="fw-bold text-danger mb-2">
                                    <i class="fas fa-trash me-2"></i>Delete Account
                                </h6>
                                <p class="text-muted mb-3">
                                    Once you delete your account, there is no going back. This will permanently delete your 
                                    account and remove all associated data from our servers.
                                </p>
                                <ul class="text-muted small mb-3">
                                    <li>All your personal information will be permanently deleted</li>
                                    <li>You will lose access to all associated data</li>
                                    <li>This action cannot be reversed</li>
                                </ul>
                            </div>
                            <div class="col-md-4 text-end">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security & Password Section -->
            <div class="profile-section" id="security" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="card-title mb-1">Security & Password</h4>
                                    <p class="text-muted mb-0 small">Manage your password and security settings</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-shield-check me-1"></i>Secure
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Success!</strong> Your password has been updated successfully.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Security Overview -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-key fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-1">Password</h6>
                                    <small class="text-muted">Last changed {{ $user->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-envelope-check fa-2x text-success mb-2"></i>
                                    <h6 class="mb-1">Email Verification</h6>
                                    <small class="text-{{ $user->hasVerifiedEmail() ? 'success' : 'warning' }}">
                                        {{ $user->hasVerifiedEmail() ? 'Verified' : 'Not Verified' }}
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                    <h6 class="mb-1">Last Login</h6>
                                    <small class="text-muted">{{ $user->updated_at->format('M d, Y H:i') }}</small>
                                </div>
                            </div>
                        </div>

                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Account Statistics Section -->
            <div class="profile-section" id="account-stats" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Account Statistics</h4>
                                <p class="text-muted mb-0 small">Overview of your account activity and statistics</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-calendar-alt fa-2x"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="card-title text-white mb-1">Account Age</h6>
                                                <h4 class="mb-0">{{ $user->created_at->diffForHumans(null, true) }}</h4>
                                                <small class="text-white-50">Since {{ $user->created_at->format('F Y') }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-user-check fa-2x"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="card-title text-white mb-1">Account Status</h6>
                                                <h4 class="mb-0">Active</h4>
                                                <small class="text-white-50">Full access granted</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Property</th>
                                                <th>Value</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><i class="fas fa-envelope me-2 text-info"></i>Email Address</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $user->hasVerifiedEmail() ? 'success' : 'warning' }}">
                                                        {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><i class="fas fa-user-tag me-2 text-primary"></i>Role</td>
                                                <td>{{ ucfirst($user->role) }}</td>
                                                <td><span class="badge bg-info">Active</span></td>
                                            </tr>
                                            <tr>
                                                <td><i class="fas fa-clock me-2 text-secondary"></i>Created</td>
                                                <td>{{ $user->created_at->format('F d, Y \a\t H:i') }}</td>
                                                <td><span class="badge bg-light text-dark">{{ $user->created_at->diffForHumans() }}</span></td>
                                            </tr>
                                            <tr>
                                                <td><i class="fas fa-edit me-2 text-warning"></i>Last Updated</td>
                                                <td>{{ $user->updated_at->format('F d, Y \a\t H:i') }}</td>
                                                <td><span class="badge bg-light text-dark">{{ $user->updated_at->diffForHumans() }}</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preferences Section -->
            <div class="profile-section" id="preferences" style="display: none;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-cog"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1">Preferences</h4>
                                <p class="text-muted mb-0 small">Customize your account preferences and settings</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-palette me-2 text-primary"></i>Appearance
                                </h6>
                                <div class="mb-3">
                                    <label class="form-label">Theme</label>
                                    <select class="form-select" disabled>
                                        <option>Light (Default)</option>
                                        <option>Dark</option>
                                        <option>Auto</option>
                                    </select>
                                    <div class="form-text">Theme selection coming soon</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Language</label>
                                    <select class="form-select" disabled>
                                        <option>English (Default)</option>
                                        <option>Indonesian</option>
                                    </select>
                                    <div class="form-text">Multi-language support coming soon</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-bell me-2 text-warning"></i>Notifications
                                </h6>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked disabled>
                                    <label class="form-check-label" for="emailNotifications">
                                        Email Notifications
                                    </label>
                                    <div class="form-text">System notifications via email</div>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="browserNotifications" disabled>
                                    <label class="form-check-label" for="browserNotifications">
                                        Browser Notifications
                                    </label>
                                    <div class="form-text">Real-time browser notifications</div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Coming Soon!</strong> More preference options will be available in future updates.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone Section -->
            <div class="profile-section" id="danger-zone" style="display: none;">
                <div class="card border-danger shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h4 class="card-title mb-1 text-white">Danger Zone</h4>
                                <p class="mb-0 text-white-50">Irreversible and destructive actions</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning!</strong> Actions in this section are permanent and cannot be undone. 
                            Please proceed with caution.
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="fw-bold text-danger mb-2">
                                    <i class="fas fa-trash me-2"></i>Delete Account
                                </h6>
                                <p class="text-muted mb-3">
                                    Once you delete your account, there is no going back. This will permanently delete your 
                                    account and remove all associated data from our servers.
                                </p>
                                <ul class="text-muted small mb-3">
                                    <li>All your personal information will be permanently deleted</li>
                                    <li>You will lose access to all associated data</li>
                                    <li>This action cannot be reversed</li>
                                </ul>
                            </div>
                            <div class="col-md-4 text-end">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.profile-menu {
    padding: 0;
}

.menu-section {
    border-bottom: 1px solid #f1f3f4;
}

.menu-section:last-child {
    border-bottom: none;
}

.menu-section-header {
    padding: 1rem 1.5rem 0.5rem;
    font-size: 0.85rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #f8f9fa;
    margin-bottom: 0.5rem;
}

.menu-section-items {
    padding-bottom: 0.5rem;
}

.menu-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    color: #495057;
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    font-size: 0.9rem;
}

.menu-item:hover {
    background-color: #f8f9fa;
    border-left-color: #007bff;
    color: #007bff;
    text-decoration: none;
    transform: translateX(2px);
}

.menu-item.active {
    background-color: #e3f2fd;
    border-left-color: #007bff;
    color: #007bff;
    font-weight: 500;
}

.menu-item.active i {
    color: #007bff !important;
}

.menu-item i {
    width: 16px;
    text-align: center;
    color: #6c757d;
}

.profile-section {
    animation: fadeIn 0.4s ease-in-out;
}

@keyframes fadeIn {
    from { 
        opacity: 0; 
        transform: translateY(15px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

.card {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    border-color: #dee2e6;
}

.card-header {
    background: linear-gradient(45deg, #f8f9fa 0%, #ffffff 100%);
    border-bottom: 1px solid #e9ecef;
}

.table td {
    vertical-align: middle;
    padding: 0.75rem 0.5rem;
}

.alert {
    border: none;
    border-radius: 0.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .menu-section-header {
        padding: 0.75rem 1rem 0.25rem;
        font-size: 0.8rem;
    }
    
    .menu-item {
        padding: 0.6rem 1rem;
        font-size: 0.85rem;
    }
    
    .menu-item:hover {
        transform: none;
    }
}

/* Custom scrollbar for sidebar */
.profile-menu {
    max-height: 600px;
    overflow-y: auto;
}

.profile-menu::-webkit-scrollbar {
    width: 4px;
}

.profile-menu::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.profile-menu::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.profile-menu::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Profile navigation functionality
    const menuItems = document.querySelectorAll('.menu-item');
    const sections = document.querySelectorAll('.profile-section');
    
    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all menu items
            menuItems.forEach(menu => menu.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Hide all sections
            sections.forEach(section => section.style.display = 'none');
            
            // Show target section with animation
            const targetSection = this.dataset.section;
            const section = document.getElementById(targetSection);
            if (section) {
                section.style.display = 'block';
                
                // Scroll to top of content area
                const contentArea = document.querySelector('.col-lg-9');
                if (contentArea) {
                    contentArea.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Auto-hide success alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-warning):not(.alert-info)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            if (bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    });
    
    // Smooth scrolling for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add hover effects for menu sections
    const menuSections = document.querySelectorAll('.menu-section');
    menuSections.forEach(section => {
        const header = section.querySelector('.menu-section-header');
        const items = section.querySelectorAll('.menu-item');
        
        // Highlight section on hover
        items.forEach(item => {
            item.addEventListener('mouseenter', function() {
                header.style.color = '#007bff';
                header.style.transition = 'color 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                if (!this.classList.contains('active')) {
                    header.style.color = '#6c757d';
                }
            });
        });
        
        // Keep section highlighted if active item is in it
        const activeItem = section.querySelector('.menu-item.active');
        if (activeItem) {
            header.style.color = '#007bff';
        }
    });
    
    // Handle responsive menu collapse
    function handleResponsiveMenu() {
        const sidebar = document.querySelector('.col-lg-3');
        const content = document.querySelector('.col-lg-9');
        
        if (window.innerWidth < 992) {
            // Mobile: make sidebar collapsible
            sidebar.classList.add('mb-4');
        } else {
            sidebar.classList.remove('mb-4');
        }
    }
    
    // Initial call and resize listener
    handleResponsiveMenu();
    window.addEventListener('resize', handleResponsiveMenu);
});
</script>
@endpush
@extends('layouts.customer-app')

@section('title', 'Change Password')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-key me-2 text-warning"></i>Change Password
                </h4>
            </div>
        </div>
    </div>

    <!-- Password Update Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-lock fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="header-title mb-1">Update Password</h4>
                            <p class="text-muted mb-0">Ensure your account is using a long, random password to stay secure.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            Password updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Password Update Form -->
                    <form method="post" action="{{ route('profile.password.update') }}" class="needs-validation" novalidate>
                        @csrf
                        @method('put')

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="update_password_current_password" class="form-label fw-semibold">
                                    <i class="fas fa-key me-2 text-secondary"></i>Current Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" 
                                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                                       id="update_password_current_password" 
                                       name="current_password" 
                                       autocomplete="current-password"
                                       placeholder="Enter your current password">
                                @error('current_password', 'updatePassword')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="update_password_password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2 text-primary"></i>New Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" 
                                       class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                                       id="update_password_password" 
                                       name="password" 
                                       autocomplete="new-password"
                                       placeholder="Enter new password">
                                @error('password', 'updatePassword')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Password should be at least 8 characters long
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="update_password_password_confirmation" class="form-label fw-semibold">
                                    <i class="fas fa-check-double me-2 text-success"></i>Confirm Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" 
                                       class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                                       id="update_password_password_confirmation" 
                                       name="password_confirmation" 
                                       autocomplete="new-password"
                                       placeholder="Confirm new password">
                                @error('password_confirmation', 'updatePassword')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key me-1"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Security Tips Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-shield-alt me-2 text-warning"></i>Security Tips
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Use at least 8 characters
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Include uppercase and lowercase letters
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Add numbers and special characters
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check text-success me-2"></i>
                            Don't use common words or phrases
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-hide success alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert:not(.alert-warning)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
@endpush
<!-- Update Password Form -->
<form method="post" action="{{ route('password.update') }}" class="needs-validation" novalidate>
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

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            Password updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</form>
@extends('layouts.customer-app')

@section('title', 'Delete Account')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-trash me-2 text-danger"></i>Delete Account
                </h4>
            </div>
        </div>
    </div>

    <!-- Delete Account Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-danger shadow-sm">
                <div class="card-header bg-danger text-white">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="header-title text-white mb-1">Delete Account</h4>
                            <p class="mb-0 text-white-50">Permanently delete your account and all associated data.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning!</strong> Once your account is deleted, all of its resources and data will be permanently deleted. 
                        Before deleting your account, please download any data or information that you wish to retain.
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="fw-bold text-danger mb-3">
                                <i class="fas fa-trash me-2"></i>What will be deleted:
                            </h6>
                            <ul class="text-muted mb-4">
                                <li>All your personal information will be permanently deleted</li>
                                <li>Your order history will be removed</li>
                                <li>Shopping cart contents will be cleared</li>
                                <li>You will lose access to all associated data</li>
                                <li>This action cannot be reversed</li>
                            </ul>

                            <!-- Delete User Form -->
                            <div class="text-center">
                                <button type="button" 
                                        class="btn btn-danger btn-lg" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteAccountModal">
                                    <i class="fas fa-trash me-2"></i>Delete My Account
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Account Summary Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-user me-2 text-primary"></i>Account Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-user fa-lg"></i>
                        </div>
                    </div>
                    <h6 class="text-center mb-3">{{ $user->name }}</h6>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Email:</span>
                        <span class="small">{{ $user->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Role:</span>
                        <span class="badge bg-success small">Customer</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Member Since:</span>
                        <span class="small">{{ $user->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteAccountModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Delete Account
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-exclamation-triangle fa-4x text-danger"></i>
                    </div>
                    
                    <h6 class="fw-bold mb-3 text-center">Are you absolutely sure?</h6>
                    
                    <p class="text-muted mb-4 text-center">
                        This action <strong>cannot be undone</strong>. This will permanently delete your account 
                        and remove all of your data from our servers.
                    </p>

                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Final Warning:</strong> All your data will be permanently lost!
                    </div>
                    
                    <div class="mb-3">
                        <label for="delete_password" class="form-label fw-semibold">
                            <i class="fas fa-key me-2"></i>Enter your password to confirm <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror" 
                               id="delete_password" 
                               name="password" 
                               placeholder="Enter your password to confirm deletion"
                               required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Yes, Delete My Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Show delete modal if there are userDeletion errors
document.addEventListener('DOMContentLoaded', function() {
    @if($errors->userDeletion->isNotEmpty())
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
        deleteModal.show();
    @endif
});
</script>
@endpush
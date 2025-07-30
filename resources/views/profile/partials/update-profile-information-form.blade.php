<!-- Profile Information Form -->
<form method="post" action="{{ route('profile.update') }}" class="needs-validation" novalidate>
    @csrf
    @method('patch')

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="name" class="form-label fw-semibold">
                <i class="fas fa-user me-2 text-primary"></i>Full Name <span class="text-danger">*</span>
            </label>
            <input type="text" 
                   class="form-control @error('name') is-invalid @enderror" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $user->name) }}" 
                   required 
                   autofocus 
                   autocomplete="name"
                   placeholder="Enter your full name">
            @error('name')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="email" class="form-label fw-semibold">
                <i class="fas fa-envelope me-2 text-info"></i>Email Address <span class="text-danger">*</span>
            </label>
            <input type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   id="email" 
                   name="email" 
                   value="{{ old('email', $user->email) }}" 
                   required 
                   autocomplete="username"
                   placeholder="Enter your email address">
            @error('email')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                </div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Your email address is unverified.
                        <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 text-decoration-underline">
                                Click here to re-send the verification email.
                            </button>
                        </form>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            A new verification link has been sent to your email address.
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if(isset($user->role))
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">
                <i class="fas fa-user-tag me-2 text-success"></i>Role
            </label>
            <input type="text" 
                   class="form-control" 
                   value="{{ 
                       $user->role === 'admin' ? 'Administrator' : 
                       ($user->role === 'pharmacist' ? 'Pharmacist' : 
                       ($user->role === 'customer' ? 'Customer' : 'User'))
                   }}" 
                   readonly>
            <div class="form-text">
                <i class="fas fa-info-circle me-1"></i>Your role determines your access permissions
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">
                <i class="fas fa-calendar me-2 text-warning"></i>Member Since
            </label>
            <input type="text" 
                   class="form-control" 
                   value="{{ $user->created_at->format('F d, Y') }}" 
                   readonly>
            <div class="form-text">
                <i class="fas fa-info-circle me-1"></i>Account creation date
            </div>
        </div>
    </div>
    @endif

    <div class="d-flex justify-content-end gap-2">
        <button type="reset" class="btn btn-outline-secondary">
            <i class="fas fa-undo me-1"></i>Reset
        </button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>Save Changes
        </button>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            Profile updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</form>
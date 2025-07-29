<x-guest-layout>
    <div class="login-container">
        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4">
                {{ session('status') }}
            </div>
        @endif

        <!-- Product Name -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">ApotekPro</h2>
            <p class="text-muted">Pharmacy Management System</p>
        </div>

        <!-- Test Credentials -->
        <div class="mb-4">
            <h6 class="mb-3">Test Credentials (Click to auto-fill):</h6>
            
            <!-- Admin Credentials -->
            <div class="credential-card" onclick="fillCredentials('admin@apotekpro.com', 'admin123')">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Administrator</strong>
                        <div class="small text-muted">Full system access</div>
                    </div>
                    <div class="text-end small">
                        <div>admin@apotekpro.com</div>
                        <div class="text-muted">admin123</div>
                    </div>
                </div>
            </div>

            <!-- Pharmacist Credentials -->
            <div class="credential-card" onclick="fillCredentials('pharmacist@apotekpro.com', 'pharmacist123')">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Pharmacist</strong>
                        <div class="small text-muted">Sales & inventory</div>
                    </div>
                    <div class="text-end small">
                        <div>pharmacist@apotekpro.com</div>
                        <div class="text-muted">pharmacist123</div>
                    </div>
                </div>
            </div>

            <!-- Customer Credentials -->
            <div class="credential-card" onclick="fillCredentials('customer@apotekpro.com', 'customer123')">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Customer</strong>
                        <div class="small text-muted">Browse & purchase</div>
                    </div>
                    <div class="text-end small">
                        <div>customer@apotekpro.com</div>
                        <div class="text-muted">customer123</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" 
                       class="form-control @error('email') is-invalid @enderror" 
                       required autofocus autocomplete="username"
                       placeholder="Enter your email address">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" 
                           class="form-control has-toggle @error('password') is-invalid @enderror" 
                           required autocomplete="current-password"
                           placeholder="Enter your password">
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i id="passwordToggle" class="fas fa-eye-slash" style="font-size: 14px;"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
                    <label class="form-check-label" for="remember_me">
                        Remember me
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none small">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <button type="submit" class="btn btn-primary w-100">
                Sign In
            </button>
        </form>

        <!-- Registration Link -->
        @if (Route::has('register'))
            <div class="text-center mt-4">
                <p class="text-muted small">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-decoration-none">Create one here</a>
                </p>
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        // Fill credentials function
        function fillCredentials(email, password) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            emailInput.value = email;
            passwordInput.value = password;
            
            // Add visual feedback
            emailInput.style.borderColor = '#28a745';
            passwordInput.style.borderColor = '#28a745';
            
            // Remove feedback after 2 seconds
            setTimeout(() => {
                emailInput.style.borderColor = '';
                passwordInput.style.borderColor = '';
            }, 2000);
        }

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('passwordToggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
    @endpush
</x-guest-layout>

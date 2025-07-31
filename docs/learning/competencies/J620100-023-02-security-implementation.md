# J.620100.023.02 - Mengimplementasikan Keamanan Aplikasi

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk mengimplementasikan security measures yang komprehensif dalam aplikasi web. Meliputi authentication, authorization, data protection, input validation, CSRF protection, dan security best practices untuk melindungi aplikasi dari berbagai ancaman keamanan.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan authentication system yang aman
-   ✅ Menerapkan authorization dan role-based access control
-   ✅ Melindungi aplikasi dari common security vulnerabilities
-   ✅ Mengamankan data dengan encryption dan hashing
-   ✅ Mengimplementasikan input validation dan sanitization
-   ✅ Menerapkan security headers dan HTTPS configuration

## 🔐 **Implementasi Security di ApotekPro**

### **1. Authentication & Session Management**

#### **🔑 User Authentication System**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/Auth/LoginController.php`

```php
// app/Http/Controllers/Auth/LoginController.php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * SECURE LOGIN dengan rate limiting
     */
    public function login(Request $request)
    {
        // INPUT VALIDATION
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        // RATE LIMITING untuk prevent brute force
        $key = 'login.' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds."
            ]);
        }

        // ATTEMPT LOGIN dengan secure checking
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // CLEAR rate limiting on success
            RateLimiter::clear($key);

            // REGENERATE session untuk prevent session fixation
            $request->session()->regenerate();

            // LOG successful login
            \Log::info('User logged in', [
                'user_id' => Auth::id(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return redirect()->intended($this->getRedirectPath());
        }

        // INCREMENT failed attempts
        RateLimiter::hit($key, 60); // 1 minute lockout per attempt

        // LOG failed login attempt
        \Log::warning('Failed login attempt', [
            'email' => $credentials['email'],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * ROLE-BASED redirect path
     */
    private function getRedirectPath()
    {
        $user = Auth::user();

        return match($user->role) {
            'admin' => '/admin/dashboard',
            'pharmacist' => '/dashboard',
            'customer' => '/customer/dashboard',
            default => '/home'
        };
    }

    /**
     * SECURE LOGOUT dengan session cleanup
     */
    public function logout(Request $request)
    {
        \Log::info('User logged out', [
            'user_id' => Auth::id(),
            'ip' => $request->ip()
        ]);

        Auth::logout();

        // INVALIDATE session
        $request->session()->invalidate();

        // REGENERATE CSRF token
        $request->session()->regenerateToken();

        return redirect('/login')->with('message', 'You have been logged out successfully.');
    }
}
```

#### **🛡️ Password Security & Hashing**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/User.php` (password management)

```php
// app/Models/User.php - Password Security
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * AUTOMATIC PASSWORD HASHING
     */
    protected $casts = [
        'password' => 'hashed', // Laravel 10+ automatic hashing
        'email_verified_at' => 'datetime',
    ];

    /**
     * CUSTOM PASSWORD VALIDATION
     */
    public function setPasswordAttribute($password)
    {
        // VALIDATE password strength
        if (!$this->isStrongPassword($password)) {
            throw new \InvalidArgumentException('Password must meet security requirements');
        }

        // HASH dengan cost factor untuk security
        $this->attributes['password'] = Hash::make($password, [
            'rounds' => 12, // Increase cost for better security
        ]);
    }

    /**
     * PASSWORD STRENGTH validation
     */
    private function isStrongPassword($password)
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password);
    }

    /**
     * CHECK if password needs rehashing
     */
    public function needsPasswordRehash()
    {
        return Hash::needsRehash($this->password);
    }

    /**
     * VERIFY password dengan timing attack protection
     */
    public function verifyPassword($password)
    {
        return Hash::check($password, $this->password);
    }

    /**
     * PASSWORD RESET security
     */
    public function generatePasswordResetToken()
    {
        $token = \Str::random(64);

        // STORE token dengan expiration
        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $this->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        return $token;
    }
}
```

### **2. Authorization & Access Control**

#### **🚪 Role-Based Access Control (RBAC)**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Middleware/CheckRole.php`

```php
// app/Http/Middleware/CheckRole.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * ROLE-BASED ACCESS CONTROL
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // CHECK if user is authenticated
        if (!Auth::check()) {
            return redirect('login')->with('error', 'Authentication required');
        }

        $user = Auth::user();

        // CHECK user role authorization
        if (!$this->hasRequiredRole($user, $roles)) {
            // LOG unauthorized access attempt
            \Log::warning('Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'route' => $request->route()->getName(),
                'ip' => $request->ip()
            ]);

            abort(403, 'Access denied. Required roles: ' . implode(', ', $roles));
        }

        return $next($request);
    }

    /**
     * CHECK if user has required role
     */
    private function hasRequiredRole($user, $roles)
    {
        return in_array($user->role, $roles);
    }
}
```

#### **🔐 Permission-Based Authorization**

**📂 Bukti Implementasi:**

-   **File**: `app/Policies/DrugPolicy.php`

```php
// app/Policies/DrugPolicy.php
<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Drug;

class DrugPolicy
{
    /**
     * VIEW ANY drugs permission
     */
    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin', 'pharmacist', 'customer']);
    }

    /**
     * VIEW specific drug permission
     */
    public function view(User $user, Drug $drug)
    {
        // Everyone can view available drugs
        if ($drug->isAvailable() && !$drug->isExpired()) {
            return true;
        }

        // Only admin and pharmacist can view unavailable drugs
        return in_array($user->role, ['admin', 'pharmacist']);
    }

    /**
     * CREATE drug permission
     */
    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'pharmacist']);
    }

    /**
     * UPDATE drug permission
     */
    public function update(User $user, Drug $drug)
    {
        if ($user->role === 'admin') {
            return true; // Admin can update any drug
        }

        if ($user->role === 'pharmacist') {
            // Pharmacist can only update non-critical fields
            return !$this->isCriticalUpdate($drug);
        }

        return false;
    }

    /**
     * DELETE drug permission
     */
    public function delete(User $user, Drug $drug)
    {
        // Only admin can delete drugs
        if ($user->role !== 'admin') {
            return false;
        }

        // Cannot delete if there are pending orders
        return !$drug->purchaseItems()->whereHas('purchase', function($q) {
            $q->where('status', 'pending');
        })->exists();
    }

    /**
     * CHECK if update involves critical fields
     */
    private function isCriticalUpdate(Drug $drug)
    {
        $criticalFields = ['harga', 'TanggalKadaluarsa'];

        foreach ($criticalFields as $field) {
            if ($drug->isDirty($field)) {
                return true;
            }
        }

        return false;
    }
}
```

### **3. Input Validation & Sanitization**

#### **✅ Comprehensive Input Validation**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Requests/StoreDrugRequest.php`

```php
// app/Http/Requests/StoreDrugRequest.php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDrugRequest extends FormRequest
{
    /**
     * AUTHORIZATION check
     */
    public function authorize()
    {
        return $this->user()->can('create', \App\Models\Drug::class);
    }

    /**
     * VALIDATION RULES dengan security focus
     */
    public function rules()
    {
        return [
            'nama' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-\_\.]+$/', // Prevent special characters
                Rule::unique('drugs')->whereNull('deleted_at')
            ],
            'deskripsi' => [
                'required',
                'string',
                'min:10',
                'max:1000',
                'regex:/^[a-zA-Z0-9\s\.\,\-\_\!\?]+$/' // Limited special chars
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
                'decimal:0,2'
            ],
            'stok' => [
                'required',
                'integer',
                'min:0',
                'max:99999'
            ],
            'kategori_id' => [
                'required',
                'integer',
                'exists:categories,id'
            ],
            'TanggalKadaluarsa' => [
                'nullable',
                'date',
                'after:today',
                'before:' . now()->addYears(10)->format('Y-m-d')
            ]
        ];
    }

    /**
     * CUSTOM VALIDATION MESSAGES
     */
    public function messages()
    {
        return [
            'nama.regex' => 'Drug name contains invalid characters.',
            'deskripsi.regex' => 'Description contains invalid characters.',
            'TanggalKadaluarsa.after' => 'Expiry date must be in the future.',
            'TanggalKadaluarsa.before' => 'Expiry date cannot be more than 10 years from now.'
        ];
    }

    /**
     * SANITIZE input data
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'nama' => $this->sanitizeString($this->nama),
            'deskripsi' => $this->sanitizeString($this->deskripsi),
            'harga' => $this->sanitizeNumeric($this->harga),
            'stok' => $this->sanitizeInteger($this->stok)
        ]);
    }

    /**
     * STRING SANITIZATION
     */
    private function sanitizeString($value)
    {
        if (!$value) return $value;

        // Remove potentially dangerous characters
        $value = strip_tags($value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        $value = trim($value);

        return $value;
    }

    /**
     * NUMERIC SANITIZATION
     */
    private function sanitizeNumeric($value)
    {
        if (!$value) return null;

        // Remove non-numeric characters except decimal point
        $value = preg_replace('/[^0-9.]/', '', $value);

        return is_numeric($value) ? (float)$value : null;
    }

    /**
     * INTEGER SANITIZATION
     */
    private function sanitizeInteger($value)
    {
        if (!$value) return null;

        // Remove non-numeric characters
        $value = preg_replace('/[^0-9]/', '', $value);

        return is_numeric($value) ? (int)$value : null;
    }
}
```

### **4. CSRF & XSS Protection**

#### **🛡️ CSRF Protection Implementation**

**📂 Bukti Implementasi:**

-   **File**: `resources/views/layouts/app.blade.php`

```php
<!-- CSRF Token dalam meta tag -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- CSRF Protection dalam forms -->
<form method="POST" action="{{ route('drugs.store') }}">
    @csrf

    <!-- Form fields -->
    <input type="text" name="nama" value="{{ old('nama') }}">

    <!-- XSS Protection dalam output -->
    <p>Drug Name: {{ $drug->nama }}</p> <!-- Auto-escaped -->
    <p>Description: {!! Str::limit(strip_tags($drug->deskripsi), 100) !!}</p>
</form>

<!-- AJAX CSRF Setup -->
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
</script>
```

#### **🚫 XSS Prevention Middleware**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Middleware/XssProtection.php`

```php
// app/Http/Middleware/XssProtection.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class XssProtection
{
    /**
     * XSS PROTECTION untuk all inputs
     */
    public function handle(Request $request, Closure $next)
    {
        // SANITIZE all input data
        $input = $request->all();
        $sanitized = $this->sanitizeArray($input);
        $request->merge($sanitized);

        $response = $next($request);

        // ADD security headers
        return $response->header('X-Content-Type-Options', 'nosniff')
                       ->header('X-Frame-Options', 'DENY')
                       ->header('X-XSS-Protection', '1; mode=block')
                       ->header('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * RECURSIVE array sanitization
     */
    private function sanitizeArray($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeArray'], $data);
        }

        return $this->sanitizeString($data);
    }

    /**
     * STRING XSS sanitization
     */
    private function sanitizeString($data)
    {
        if (!is_string($data)) {
            return $data;
        }

        // REMOVE script tags and dangerous attributes
        $data = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi', '', $data);
        $data = preg_replace('/on\w+="[^"]*"/i', '', $data);
        $data = preg_replace('/javascript:/i', '', $data);
        $data = preg_replace('/vbscript:/i', '', $data);
        $data = preg_replace('/data:/i', '', $data);

        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}
```

### **5. Data Encryption & Secure Storage**

#### **🔐 Sensitive Data Encryption**

**📂 Bukti Implementasi:**

-   **File**: `app/Models/User.php` (data encryption)

```php
// app/Models/User.php - Data Encryption
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    /**
     * ENCRYPT sensitive attributes
     */
    protected $casts = [
        'phone' => 'encrypted',
        'address' => 'encrypted',
    ];

    /**
     * CUSTOM encryption untuk credit card (jika ada)
     */
    protected function creditCard(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    /**
     * MASK sensitive data untuk logging
     */
    public function toArray()
    {
        $array = parent::toArray();

        // MASK sensitive fields
        if (isset($array['phone'])) {
            $array['phone'] = $this->maskPhone($array['phone']);
        }

        if (isset($array['email'])) {
            $array['email'] = $this->maskEmail($array['email']);
        }

        return $array;
    }

    private function maskPhone($phone)
    {
        return substr($phone, 0, 3) . '****' . substr($phone, -2);
    }

    private function maskEmail($email)
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1];

        return substr($name, 0, 2) . '***@' . $domain;
    }
}
```

### **6. SQL Injection Prevention**

#### **💉 Query Builder Security**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/DrugController.php`

```php
// app/Http/Controllers/DrugController.php - SQL Injection Prevention
public function search(Request $request)
{
    $searchTerm = $request->validate([
        'q' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s]+$/'
    ])['q'];

    // SAFE PARAMETERIZED QUERIES
    $drugs = Drug::where('nama', 'LIKE', '%' . $searchTerm . '%')
                 ->orWhere('deskripsi', 'LIKE', '%' . $searchTerm . '%')
                 ->with('category:id,nama')
                 ->paginate(15);

    // NEVER use raw concatenation like this:
    // $drugs = DB::select("SELECT * FROM drugs WHERE nama LIKE '%{$searchTerm}%'");

    return view('drugs.search', compact('drugs', 'searchTerm'));
}

/**
 * SAFE raw query dengan parameter binding
 */
public function advancedSearch(Request $request)
{
    $filters = $request->validate([
        'category_id' => 'nullable|integer|exists:categories,id',
        'min_price' => 'nullable|numeric|min:0',
        'max_price' => 'nullable|numeric|min:0',
        'in_stock' => 'nullable|boolean'
    ]);

    $drugs = DB::table('drugs')
               ->leftJoin('categories', 'drugs.kategori_id', '=', 'categories.id')
               ->select('drugs.*', 'categories.nama as category_name')
               ->when($filters['category_id'], function ($query, $categoryId) {
                   return $query->where('drugs.kategori_id', '=', $categoryId);
               })
               ->when($filters['min_price'], function ($query, $minPrice) {
                   return $query->where('drugs.harga', '>=', $minPrice);
               })
               ->when($filters['max_price'], function ($query, $maxPrice) {
                   return $query->where('drugs.harga', '<=', $maxPrice);
               })
               ->when($filters['in_stock'], function ($query) {
                   return $query->where('drugs.stok', '>', 0);
               })
               ->whereNull('drugs.deleted_at')
               ->paginate(15);

    return response()->json($drugs);
}
```

### **7. Security Headers & HTTPS**

#### **🔒 Security Headers Middleware**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Middleware/SecurityHeaders.php`

```php
// app/Http/Middleware/SecurityHeaders.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // COMPREHENSIVE security headers
        $headers = [
            // Prevent clickjacking
            'X-Frame-Options' => 'DENY',

            // XSS protection
            'X-XSS-Protection' => '1; mode=block',

            // Content type sniffing prevention
            'X-Content-Type-Options' => 'nosniff',

            // Referrer policy
            'Referrer-Policy' => 'strict-origin-when-cross-origin',

            // Content Security Policy
            'Content-Security-Policy' => implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net",
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
                "font-src 'self' https://fonts.gstatic.com",
                "img-src 'self' data: https:",
                "connect-src 'self'",
                "frame-ancestors 'none'",
                "base-uri 'self'",
                "form-action 'self'"
            ]),

            // Strict Transport Security (HTTPS only)
            'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains; preload',

            // Permissions policy
            'Permissions-Policy' => implode(', ', [
                'geolocation=()',
                'microphone=()',
                'camera=()',
                'payment=(self)',
                'usb=()',
                'magnetometer=()',
                'accelerometer=()',
                'gyroscope=()'
            ])
        ];

        foreach ($headers as $header => $value) {
            $response->header($header, $value);
        }

        return $response;
    }
}
```

## 🛠️ **Latihan Praktis**

### **1. Security Audit**

Lakukan comprehensive security review:

```php
// - Penetration testing simulation
// - Vulnerability assessment
// - Code security analysis
// - Dependency security checking
```

### **2. Advanced Authentication**

Implementasikan two-factor authentication:

```php
// - TOTP (Time-based One-Time Password)
// - SMS verification
// - Email confirmation
// - Backup codes generation
```

### **3. Security Monitoring**

Buat security monitoring system:

```php
// - Failed login attempt tracking
// - Suspicious activity detection
// - Real-time alert system
// - Security metrics dashboard
```

---

**💡 Kesimpulan:** Implementasi security di ApotekPro mendemonstrasikan penerapan comprehensive security measures, mulai dari authentication dan authorization hingga data protection dan vulnerability prevention, untuk melindungi aplikasi dari various security threats.

**🎯 Poin Pembelajaran Utama:**

-   **Authentication Security** dengan rate limiting dan secure session management
-   **Authorization Control** melalui role-based dan permission-based access
-   **Input Validation** yang comprehensive untuk prevent injection attacks
-   **Data Protection** dengan encryption dan secure storage practices
-   **Security Headers** untuk protect against common web vulnerabilities

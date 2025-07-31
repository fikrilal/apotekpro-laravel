# J.620100.036.01 - Membuat User Interface dan User Experience (UI/UX)

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk merancang dan mengimplementasikan user interface yang intuitif dan user experience yang optimal dalam aplikasi web. Meliputi design principles, responsive design, accessibility, usability testing, dan interactive components yang mendukung business objectives.

### **Kriteria Unjuk Kerja:**

-   ✅ Menerapkan UI design principles dan visual hierarchy
-   ✅ Mengimplementasikan responsive design untuk multi-device compatibility
-   ✅ Menerapkan accessibility standards (WCAG) untuk inclusive design
-   ✅ Menggunakan modern CSS frameworks dan component libraries
-   ✅ Mengoptimalkan user experience flows dan interaction patterns
-   ✅ Melakukan usability testing dan iteration berdasarkan user feedback

## 🎨 **Implementasi UI/UX di ApotekPro**

### **1. Design System Foundation**

#### **🎨 Color Palette & Typography**

**📂 Bukti Implementasi:**

-   **File**: `resources/sass/_variables.scss`

```scss
// resources/sass/_variables.scss - Design System Variables

// ===== BRAND COLORS =====
$primary-color: #2563eb; // Professional blue untuk medical app
$primary-light: #3b82f6;
$primary-dark: #1d4ed8;

$secondary-color: #10b981; // Healthcare green
$secondary-light: #34d399;
$secondary-dark: #059669;

$accent-color: #f59e0b; // Warning/attention amber
$accent-light: #fbbf24;
$accent-dark: #d97706;

// ===== SEMANTIC COLORS =====
$success-color: #10b981; // Success states
$warning-color: #f59e0b; // Warning states
$error-color: #ef4444; // Error states
$info-color: #3b82f6; // Info states

// ===== NEUTRAL PALETTE =====
$gray-50: #f9fafb;
$gray-100: #f3f4f6;
$gray-200: #e5e7eb;
$gray-300: #d1d5db;
$gray-400: #9ca3af;
$gray-500: #6b7280;
$gray-600: #4b5563;
$gray-700: #374151;
$gray-800: #1f2937;
$gray-900: #111827;

// ===== TYPOGRAPHY SYSTEM =====
$font-family-primary: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
    sans-serif;
$font-family-heading: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
    sans-serif;
$font-family-mono: "JetBrains Mono", "Fira Code", "Courier New", monospace;

// FONT SIZES (Mobile-first approach)
$font-size-xs: 0.75rem; // 12px
$font-size-sm: 0.875rem; // 14px
$font-size-base: 1rem; // 16px
$font-size-lg: 1.125rem; // 18px
$font-size-xl: 1.25rem; // 20px
$font-size-2xl: 1.5rem; // 24px
$font-size-3xl: 1.875rem; // 30px
$font-size-4xl: 2.25rem; // 36px

// FONT WEIGHTS
$font-weight-light: 300;
$font-weight-normal: 400;
$font-weight-medium: 500;
$font-weight-semibold: 600;
$font-weight-bold: 700;

// ===== SPACING SYSTEM =====
$spacing-1: 0.25rem; // 4px
$spacing-2: 0.5rem; // 8px
$spacing-3: 0.75rem; // 12px
$spacing-4: 1rem; // 16px
$spacing-5: 1.25rem; // 20px
$spacing-6: 1.5rem; // 24px
$spacing-8: 2rem; // 32px
$spacing-10: 2.5rem; // 40px
$spacing-12: 3rem; // 48px
$spacing-16: 4rem; // 64px

// ===== BORDER RADIUS =====
$border-radius-sm: 0.25rem; // 4px
$border-radius: 0.375rem; // 6px
$border-radius-md: 0.5rem; // 8px
$border-radius-lg: 0.75rem; // 12px
$border-radius-xl: 1rem; // 16px
$border-radius-full: 9999px; // Full rounded

// ===== SHADOWS =====
$shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
$shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
$shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
$shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
$shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);

// ===== BREAKPOINTS =====
$breakpoint-sm: 640px;
$breakpoint-md: 768px;
$breakpoint-lg: 1024px;
$breakpoint-xl: 1280px;
$breakpoint-2xl: 1536px;

// ===== Z-INDEX LAYERS =====
$z-dropdown: 1000;
$z-sticky: 1020;
$z-fixed: 1030;
$z-modal-backdrop: 1040;
$z-modal: 1050;
$z-popover: 1060;
$z-tooltip: 1070;
$z-toast: 1080;
```

#### **🧩 Component Architecture**

**📂 Bukti Implementasi:**

-   **File**: `resources/sass/components/_buttons.scss`

```scss
// resources/sass/components/_buttons.scss - Button Component System

// ===== BASE BUTTON STYLES =====
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: $spacing-2;

    padding: $spacing-3 $spacing-4;
    border: 1px solid transparent;
    border-radius: $border-radius;

    font-family: $font-family-primary;
    font-size: $font-size-sm;
    font-weight: $font-weight-medium;
    line-height: 1.5;
    text-align: center;
    text-decoration: none;

    cursor: pointer;
    transition: all 0.15s ease-in-out;
    user-select: none;
    white-space: nowrap;

    // FOCUS states untuk accessibility
    &:focus {
        outline: 2px solid transparent;
        outline-offset: 2px;
        box-shadow: 0 0 0 2px rgba($primary-color, 0.5);
    }

    // DISABLED states
    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        pointer-events: none;
    }

    // LOADING state
    &.btn-loading {
        position: relative;
        color: transparent;

        &::after {
            content: "";
            position: absolute;
            width: 1rem;
            height: 1rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
    }
}

// ===== BUTTON VARIANTS =====
.btn-primary {
    background-color: $primary-color;
    border-color: $primary-color;
    color: white;

    &:hover:not(:disabled) {
        background-color: $primary-dark;
        border-color: $primary-dark;
        transform: translateY(-1px);
        box-shadow: $shadow-md;
    }

    &:active {
        background-color: $primary-dark;
        transform: translateY(0);
    }
}

.btn-secondary {
    background-color: $secondary-color;
    border-color: $secondary-color;
    color: white;

    &:hover:not(:disabled) {
        background-color: $secondary-dark;
        border-color: $secondary-dark;
        transform: translateY(-1px);
        box-shadow: $shadow-md;
    }
}

.btn-outline-primary {
    background-color: transparent;
    border-color: $primary-color;
    color: $primary-color;

    &:hover:not(:disabled) {
        background-color: $primary-color;
        color: white;
    }
}

.btn-ghost {
    background-color: transparent;
    border-color: transparent;
    color: $gray-600;

    &:hover:not(:disabled) {
        background-color: $gray-100;
        color: $gray-900;
    }
}

.btn-danger {
    background-color: $error-color;
    border-color: $error-color;
    color: white;

    &:hover:not(:disabled) {
        background-color: darken($error-color, 10%);
        border-color: darken($error-color, 10%);
    }
}

// ===== BUTTON SIZES =====
.btn-xs {
    padding: $spacing-1 $spacing-2;
    font-size: $font-size-xs;
    border-radius: $border-radius-sm;
}

.btn-sm {
    padding: $spacing-2 $spacing-3;
    font-size: $font-size-sm;
}

.btn-lg {
    padding: $spacing-4 $spacing-6;
    font-size: $font-size-lg;
    border-radius: $border-radius-md;
}

.btn-xl {
    padding: $spacing-5 $spacing-8;
    font-size: $font-size-xl;
    border-radius: $border-radius-lg;
}

// ===== BUTTON GROUPS =====
.btn-group {
    display: inline-flex;

    .btn {
        border-radius: 0;
        margin-left: -1px;

        &:first-child {
            border-top-left-radius: $border-radius;
            border-bottom-left-radius: $border-radius;
            margin-left: 0;
        }

        &:last-child {
            border-top-right-radius: $border-radius;
            border-bottom-right-radius: $border-radius;
        }

        &:focus,
        &:hover {
            z-index: 1;
        }
    }
}

// ===== ICON BUTTONS =====
.btn-icon {
    padding: $spacing-2;
    min-width: auto;

    &.btn-sm {
        padding: $spacing-1;
    }

    &.btn-lg {
        padding: $spacing-3;
    }
}

// ===== FLOATING ACTION BUTTON =====
.btn-fab {
    position: fixed;
    bottom: $spacing-6;
    right: $spacing-6;

    width: 3.5rem;
    height: 3.5rem;
    padding: 0;
    border-radius: $border-radius-full;

    box-shadow: $shadow-lg;
    z-index: $z-fixed;

    &:hover {
        box-shadow: $shadow-xl;
        transform: translateY(-2px);
    }

    // RESPONSIVE: Hide on small screens
    @media (max-width: $breakpoint-sm) {
        bottom: $spacing-4;
        right: $spacing-4;
        width: 3rem;
        height: 3rem;
    }
}

// ===== ANIMATIONS =====
@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}
```

### **2. Responsive Layout System**

#### **📱 Mobile-First Grid System**

**📂 Bukti Implementasi:**

-   **File**: `resources/sass/layout/_grid.scss`

```scss
// resources/sass/layout/_grid.scss - Responsive Grid System

// ===== CONTAINER SYSTEM =====
.container {
    width: 100%;
    margin-left: auto;
    margin-right: auto;
    padding-left: $spacing-4;
    padding-right: $spacing-4;

    // RESPONSIVE BREAKPOINTS
    @media (min-width: $breakpoint-sm) {
        max-width: 640px;
        padding-left: $spacing-6;
        padding-right: $spacing-6;
    }

    @media (min-width: $breakpoint-md) {
        max-width: 768px;
    }

    @media (min-width: $breakpoint-lg) {
        max-width: 1024px;
        padding-left: $spacing-8;
        padding-right: $spacing-8;
    }

    @media (min-width: $breakpoint-xl) {
        max-width: 1280px;
    }

    @media (min-width: $breakpoint-2xl) {
        max-width: 1536px;
    }
}

.container-fluid {
    width: 100%;
    padding-left: $spacing-4;
    padding-right: $spacing-4;

    @media (min-width: $breakpoint-sm) {
        padding-left: $spacing-6;
        padding-right: $spacing-6;
    }

    @media (min-width: $breakpoint-lg) {
        padding-left: $spacing-8;
        padding-right: $spacing-8;
    }
}

// ===== FLEXIBLE GRID SYSTEM =====
.row {
    display: flex;
    flex-wrap: wrap;
    margin-left: -#{$spacing-2};
    margin-right: -#{$spacing-2};

    @media (min-width: $breakpoint-sm) {
        margin-left: -#{$spacing-3};
        margin-right: -#{$spacing-3};
    }
}

.col {
    flex: 1 0 0%;
    padding-left: $spacing-2;
    padding-right: $spacing-2;

    @media (min-width: $breakpoint-sm) {
        padding-left: $spacing-3;
        padding-right: $spacing-3;
    }
}

// ===== RESPONSIVE COLUMN CLASSES =====
// Mobile-first approach
@for $i from 1 through 12 {
    .col-#{$i} {
        flex: 0 0 percentage($i / 12);
        max-width: percentage($i / 12);
        padding-left: $spacing-2;
        padding-right: $spacing-2;

        @media (min-width: $breakpoint-sm) {
            padding-left: $spacing-3;
            padding-right: $spacing-3;
        }
    }
}

// SM breakpoint
@media (min-width: $breakpoint-sm) {
    @for $i from 1 through 12 {
        .col-sm-#{$i} {
            flex: 0 0 percentage($i / 12);
            max-width: percentage($i / 12);
        }
    }

    .col-sm-auto {
        flex: 0 0 auto;
        width: auto;
    }
}

// MD breakpoint
@media (min-width: $breakpoint-md) {
    @for $i from 1 through 12 {
        .col-md-#{$i} {
            flex: 0 0 percentage($i / 12);
            max-width: percentage($i / 12);
        }
    }

    .col-md-auto {
        flex: 0 0 auto;
        width: auto;
    }
}

// LG breakpoint
@media (min-width: $breakpoint-lg) {
    @for $i from 1 through 12 {
        .col-lg-#{$i} {
            flex: 0 0 percentage($i / 12);
            max-width: percentage($i / 12);
        }
    }

    .col-lg-auto {
        flex: 0 0 auto;
        width: auto;
    }
}

// XL breakpoint
@media (min-width: $breakpoint-xl) {
    @for $i from 1 through 12 {
        .col-xl-#{$i} {
            flex: 0 0 percentage($i / 12);
            max-width: percentage($i / 12);
        }
    }

    .col-xl-auto {
        flex: 0 0 auto;
        width: auto;
    }
}

// ===== UTILITY CLASSES =====
.d-none {
    display: none !important;
}
.d-block {
    display: block !important;
}
.d-flex {
    display: flex !important;
}
.d-grid {
    display: grid !important;
}

// RESPONSIVE DISPLAY UTILITIES
@media (min-width: $breakpoint-sm) {
    .d-sm-none {
        display: none !important;
    }
    .d-sm-block {
        display: block !important;
    }
    .d-sm-flex {
        display: flex !important;
    }
    .d-sm-grid {
        display: grid !important;
    }
}

@media (min-width: $breakpoint-md) {
    .d-md-none {
        display: none !important;
    }
    .d-md-block {
        display: block !important;
    }
    .d-md-flex {
        display: flex !important;
    }
    .d-md-grid {
        display: grid !important;
    }
}

@media (min-width: $breakpoint-lg) {
    .d-lg-none {
        display: none !important;
    }
    .d-lg-block {
        display: block !important;
    }
    .d-lg-flex {
        display: flex !important;
    }
    .d-lg-grid {
        display: grid !important;
    }
}

// ===== FLEXBOX UTILITIES =====
.justify-start {
    justify-content: flex-start !important;
}
.justify-center {
    justify-content: center !important;
}
.justify-end {
    justify-content: flex-end !important;
}
.justify-between {
    justify-content: space-between !important;
}
.justify-around {
    justify-content: space-around !important;
}

.items-start {
    align-items: flex-start !important;
}
.items-center {
    align-items: center !important;
}
.items-end {
    align-items: flex-end !important;
}
.items-stretch {
    align-items: stretch !important;
}

.flex-row {
    flex-direction: row !important;
}
.flex-column {
    flex-direction: column !important;
}
.flex-wrap {
    flex-wrap: wrap !important;
}
.flex-nowrap {
    flex-wrap: nowrap !important;
}

// ===== SPACING UTILITIES =====
@each $prop, $abbrev in (margin: m, padding: p) {
    @each $size,
        $length
            in (
                0: 0,
                1: $spacing-1,
                2: $spacing-2,
                3: $spacing-3,
                4: $spacing-4,
                5: $spacing-5,
                6: $spacing-6,
                8: $spacing-8,
                10: $spacing-10,
                12: $spacing-12,
                16: $spacing-16
            )
    {
        .#{$abbrev}-#{$size} {
            #{$prop}: $length !important;
        }
        .#{$abbrev}t-#{$size} {
            #{$prop}-top: $length !important;
        }
        .#{$abbrev}r-#{$size} {
            #{$prop}-right: $length !important;
        }
        .#{$abbrev}b-#{$size} {
            #{$prop}-bottom: $length !important;
        }
        .#{$abbrev}l-#{$size} {
            #{$prop}-left: $length !important;
        }
        .#{$abbrev}x-#{$size} {
            #{$prop}-left: $length !important;
            #{$prop}-right: $length !important;
        }
        .#{$abbrev}y-#{$size} {
            #{$prop}-top: $length !important;
            #{$prop}-bottom: $length !important;
        }
    }
}
```

#### **🏗️ Layout Components Implementation**

**📂 Bukti Implementasi:**

-   **File**: `resources/views/layouts/app.blade.php`

```html
<!-- resources/views/layouts/app.blade.php - Responsive Layout -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>@yield('title', 'ApotekPro - Sistem Manajemen Apotek')</title>

        <!-- PRELOAD critical resources -->
        <link
            rel="preload"
            href="{{ asset('fonts/inter-var.woff2') }}"
            as="font"
            type="font/woff2"
            crossorigin
        />

        <!-- CRITICAL CSS inline untuk faster rendering -->
        <style>
            /* Critical CSS untuk above-the-fold content */
            body {
                font-family: "Inter", sans-serif;
                margin: 0;
            }
            .loading-spinner {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 40px;
                height: 40px;
                border: 3px solid #f3f4f6;
                border-top: 3px solid #2563eb;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                to {
                    transform: translate(-50%, -50%) rotate(360deg);
                }
            }
        </style>

        <!-- MAIN STYLESHEET -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])

        <!-- ADDITIONAL PAGE STYLES -->
        @stack('styles')
    </head>
    <body class="bg-gray-50 font-sans antialiased">
        <!-- LOADING INDICATOR -->
        <div id="loading-spinner" class="loading-spinner"></div>

        <!-- SKIP TO CONTENT untuk accessibility -->
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-primary-color text-white px-4 py-2 rounded z-50"
        >
            Skip to main content
        </a>

        <!-- MAIN LAYOUT WRAPPER -->
        <div id="app" class="min-h-screen flex flex-col">
            <!-- NAVIGATION HEADER -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <nav
                    class="container mx-auto"
                    role="navigation"
                    aria-label="Main navigation"
                >
                    <div
                        class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8"
                    >
                        <!-- MOBILE MENU BUTTON -->
                        <button
                            type="button"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-color focus:ring-offset-2"
                            aria-expanded="false"
                            aria-controls="mobile-menu"
                            id="mobile-menu-button"
                        >
                            <span class="sr-only">Open main menu</span>
                            <!-- HAMBURGER ICON -->
                            <svg
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>
                        </button>

                        <!-- LOGO -->
                        <div class="flex items-center">
                            <a
                                href="{{ route('dashboard') }}"
                                class="flex items-center space-x-2"
                            >
                                <img
                                    src="{{ asset('images/logo.svg') }}"
                                    alt="ApotekPro"
                                    class="h-8 w-auto"
                                />
                                <span
                                    class="hidden sm:block text-xl font-bold text-gray-900"
                                    >ApotekPro</span
                                >
                            </a>
                        </div>

                        <!-- DESKTOP NAVIGATION -->
                        <div
                            class="hidden lg:flex lg:items-center lg:space-x-8"
                        >
                            @include('partials.navigation-links')
                        </div>

                        <!-- USER MENU -->
                        <div class="flex items-center space-x-4">
                            <!-- NOTIFICATIONS -->
                            <button
                                type="button"
                                class="relative p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-color focus:ring-offset-2 rounded-full"
                                aria-label="View notifications"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 17h5l-5 5v-5z"
                                    />
                                </svg>
                                <span
                                    class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-white"
                                ></span>
                            </button>

                            <!-- USER DROPDOWN -->
                            @include('partials.user-dropdown')
                        </div>
                    </div>

                    <!-- MOBILE MENU -->
                    <div class="lg:hidden hidden" id="mobile-menu">
                        <div
                            class="px-2 pt-2 pb-3 space-y-1 bg-white border-t border-gray-200"
                        >
                            @include('partials.mobile-navigation-links')
                        </div>
                    </div>
                </nav>
            </header>

            <!-- MAIN CONTENT AREA -->
            <main id="main-content" class="flex-1 flex" role="main">
                <!-- SIDEBAR (Desktop) -->
                <aside class="hidden lg:flex lg:flex-shrink-0">
                    <div
                        class="flex flex-col w-64 bg-white border-r border-gray-200"
                    >
                        <div
                            class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto"
                        >
                            @include('partials.sidebar-navigation')
                        </div>
                    </div>
                </aside>

                <!-- PAGE CONTENT -->
                <div class="flex-1 flex flex-col overflow-hidden">
                    <!-- PAGE HEADER -->
                    @hasSection('page-header')
                    <header class="bg-white shadow-sm">
                        <div class="px-4 sm:px-6 lg:px-8 py-4">
                            @yield('page-header')
                        </div>
                    </header>
                    @endif

                    <!-- CONTENT AREA -->
                    <div class="flex-1 overflow-y-auto">
                        <div
                            class="container mx-auto px-4 sm:px-6 lg:px-8 py-6"
                        >
                            <!-- FLASH MESSAGES -->
                            @include('partials.flash-messages')

                            <!-- PAGE CONTENT -->
                            @yield('content')
                        </div>
                    </div>
                </div>
            </main>

            <!-- FOOTER -->
            <footer class="bg-white border-t border-gray-200 mt-auto">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div
                        class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500"
                    >
                        <p>
                            &copy; {{ date('Y') }} ApotekPro. All rights
                            reserved.
                        </p>
                        <div class="flex space-x-4 mt-2 sm:mt-0">
                            <a href="#" class="hover:text-gray-700"
                                >Privacy Policy</a
                            >
                            <a href="#" class="hover:text-gray-700"
                                >Terms of Service</a
                            >
                            <a href="#" class="hover:text-gray-700">Support</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <!-- SCRIPTS -->
        @stack('scripts')

        <!-- HIDE LOADING SPINNER when page loaded -->
        <script>
            window.addEventListener("load", function () {
                document.getElementById("loading-spinner").style.display =
                    "none";
            });
        </script>
    </body>
</html>
```

### **3. Interactive Components**

#### **💫 Advanced Form Components**

**📂 Bukti Implementasi:**

-   **File**: `resources/views/components/forms/drug-form.blade.php`

```html
<!-- resources/views/components/forms/drug-form.blade.php - Advanced Form Component -->
<div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <form
        action="{{ $action }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6 p-6"
        x-data="drugForm"
        x-init="init()"
        novalidate>

        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif

        <!-- FORM HEADER -->
        <div class="border-b border-gray-200 pb-4">
            <h2 class="text-xl font-semibold text-gray-900">
                {{ $isEdit ? 'Edit Drug Information' : 'Add New Drug' }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                {{ $isEdit ? 'Update the drug information below' : 'Fill in the details for the new drug' }}
            </p>
        </div>

        <!-- PROGRESS INDICATOR -->
        <div class="relative">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full"
                          :class="step >= 1 ? 'bg-primary-color text-white' : 'bg-gray-200 text-gray-500'">
                        1
                    </span>
                    <span class="text-sm font-medium"
                          :class="step >= 1 ? 'text-primary-color' : 'text-gray-500'">
                        Basic Info
                    </span>
                </div>

                <div class="flex items-center space-x-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full"
                          :class="step >= 2 ? 'bg-primary-color text-white' : 'bg-gray-200 text-gray-500'">
                        2
                    </span>
                    <span class="text-sm font-medium"
                          :class="step >= 2 ? 'text-primary-color' : 'text-gray-500'">
                        Pricing & Stock
                    </span>
                </div>

                <div class="flex items-center space-x-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full"
                          :class="step >= 3 ? 'bg-primary-color text-white' : 'bg-gray-200 text-gray-500'">
                        3
                    </span>
                    <span class="text-sm font-medium"
                          :class="step >= 3 ? 'text-primary-color' : 'text-gray-500'">
                        Additional Details
                    </span>
                </div>
            </div>

            <!-- PROGRESS BAR -->
            <div class="absolute top-4 left-4 right-4 h-0.5 bg-gray-200 -z-10">
                <div class="h-full bg-primary-color transition-all duration-300"
                     :style="`width: ${((step - 1) / 2) * 100}%`"></div>
            </div>
        </div>

        <!-- STEP 1: BASIC INFORMATION -->
        <div x-show="step === 1" x-transition:enter="animate-slideInRight" x-transition:leave="animate-slideOutLeft">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- DRUG NAME -->
                <div class="md:col-span-2">
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                        Drug Name <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $drug->nama ?? '') }}"
                        x-model="form.nama"
                        x-on:input="validateField('nama')"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-color focus:border-primary-color transition-colors"
                        :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.nama }"
                        placeholder="Enter drug name"
                        required>

                    <!-- ERROR MESSAGE -->
                    <p x-show="errors.nama" x-text="errors.nama" class="mt-1 text-sm text-red-600"></p>

                    <!-- SUCCESS INDICATOR -->
                    <div x-show="!errors.nama && form.nama.length > 0" class="mt-1 flex items-center text-green-600">
                        <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm">Valid name</span>
                    </div>
                </div>

                <!-- CATEGORY DROPDOWN -->
                <div>
                    <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="kategori_id"
                        name="kategori_id"
                        x-model="form.kategori_id"
                        x-on:change="validateField('kategori_id')"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-color focus:border-primary-color transition-colors"
                        :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.kategori_id }"
                        required>
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                    {{ old('kategori_id', $drug->kategori_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                    <p x-show="errors.kategori_id" x-text="errors.kategori_id" class="mt-1 text-sm text-red-600"></p>
                </div>

                <!-- EXPIRY DATE -->
                <div>
                    <label for="TanggalKadaluarsa" class="block text-sm font-medium text-gray-700 mb-2">
                        Expiry Date
                    </label>
                    <input
                        type="date"
                        id="TanggalKadaluarsa"
                        name="TanggalKadaluarsa"
                        value="{{ old('TanggalKadaluarsa', $drug->TanggalKadaluarsa ?? '') }}"
                        x-model="form.TanggalKadaluarsa"
                        x-on:change="validateField('TanggalKadaluarsa')"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-color focus:border-primary-color transition-colors"
                        :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.TanggalKadaluarsa }"
                        :min="new Date().toISOString().split('T')[0]">
                    <p x-show="errors.TanggalKadaluarsa" x-text="errors.TanggalKadaluarsa" class="mt-1 text-sm text-red-600"></p>
                </div>

                <!-- DESCRIPTION -->
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        x-model="form.deskripsi"
                        x-on:input="validateField('deskripsi')"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-color focus:border-primary-color transition-colors resize-none"
                        :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.deskripsi }"
                        placeholder="Enter drug description, usage instructions, side effects, etc."
                        required>{{ old('deskripsi', $drug->deskripsi ?? '') }}</textarea>

                    <!-- CHARACTER COUNTER -->
                    <div class="mt-1 flex justify-between text-sm">
                        <p x-show="errors.deskripsi" x-text="errors.deskripsi" class="text-red-600"></p>
                        <span class="text-gray-500" x-text="`${form.deskripsi.length}/500 characters`"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 2: PRICING & STOCK -->
        <div x-show="step === 2" x-transition:enter="animate-slideInRight" x-transition:leave="animate-slideOutLeft">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- PRICE -->
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                        Price (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            value="{{ old('harga', $drug->harga ?? '') }}"
                            x-model="form.harga"
                            x-on:input="validateField('harga')"
                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-color focus:border-primary-color transition-colors"
                            :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.harga }"
                            placeholder="0"
                            min="0"
                            step="100"
                            required>
                    </div>
                    <p x-show="errors.harga" x-text="errors.harga" class="mt-1 text-sm text-red-600"></p>

                    <!-- FORMATTED PRICE DISPLAY -->
                    <p x-show="form.harga > 0" class="mt-1 text-sm text-gray-600">
                        Formatted: <span x-text="formatCurrency(form.harga)"></span>
                    </p>
                </div>

                <!-- STOCK -->
                <div>
                    <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">
                        Initial Stock <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', $drug->stok ?? '') }}"
                        x-model="form.stok"
                        x-on:input="validateField('stok')"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-color focus:border-primary-color transition-colors"
                        :class="{ 'border-red-500 focus:ring-red-500 focus:border-red-500': errors.stok }"
                        placeholder="0"
                        min="0"
                        required>
                    <p x-show="errors.stok" x-text="errors.stok" class="mt-1 text-sm text-red-600"></p>

                    <!-- STOCK STATUS INDICATOR -->
                    <div x-show="form.stok >= 0" class="mt-1 flex items-center">
                        <div class="h-2 w-2 rounded-full mr-2"
                             :class="{
                                 'bg-red-500': form.stok < 10,
                                 'bg-yellow-500': form.stok >= 10 && form.stok < 50,
                                 'bg-green-500': form.stok >= 50
                             }"></div>
                        <span class="text-sm"
                              :class="{
                                  'text-red-600': form.stok < 10,
                                  'text-yellow-600': form.stok >= 10 && form.stok < 50,
                                  'text-green-600': form.stok >= 50
                              }"
                              x-text="getStockStatus(form.stok)"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 3: ADDITIONAL DETAILS -->
        <div x-show="step === 3" x-transition:enter="animate-slideInRight" x-transition:leave="animate-slideOutLeft">
            <!-- Additional form fields for step 3 -->
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Review and Submit</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Please review all information before submitting the form.
                </p>
            </div>
        </div>

        <!-- FORM ACTIONS -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <button
                type="button"
                x-show="step > 1"
                x-on:click="previousStep()"
                class="btn btn-outline-primary">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Previous
            </button>

            <div x-show="step < 3">
                <button
                    type="button"
                    x-on:click="nextStep()"
                    :disabled="!canProceed()"
                    class="btn btn-primary">
                    Next
                    <svg class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <div x-show="step === 3">
                <button
                    type="submit"
                    :disabled="!isFormValid() || isSubmitting"
                    x-on:click="submitForm()"
                    class="btn btn-primary">
                    <span x-show="!isSubmitting">
                        {{ $isEdit ? 'Update Drug' : 'Add Drug' }}
                    </span>
                    <span x-show="isSubmitting" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                            <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" class="opacity-75"></path>
                        </svg>
                        Processing...
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- ALPINE.JS COMPONENT -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('drugForm', () => ({
        step: 1,
        isSubmitting: false,
        form: {
            nama: '{{ old('nama', $drug->nama ?? '') }}',
            kategori_id: '{{ old('kategori_id', $drug->kategori_id ?? '') }}',
            TanggalKadaluarsa: '{{ old('TanggalKadaluarsa', $drug->TanggalKadaluarsa ?? '') }}',
            deskripsi: '{{ old('deskripsi', $drug->deskripsi ?? '') }}',
            harga: '{{ old('harga', $drug->harga ?? '') }}',
            stok: '{{ old('stok', $drug->stok ?? '') }}'
        },
        errors: {},

        init() {
            this.validateAllFields();
        },

        validateField(field) {
            // Clear previous error
            delete this.errors[field];

            switch(field) {
                case 'nama':
                    if (!this.form.nama.trim()) {
                        this.errors.nama = 'Drug name is required';
                    } else if (this.form.nama.length < 2) {
                        this.errors.nama = 'Drug name must be at least 2 characters';
                    }
                    break;

                case 'kategori_id':
                    if (!this.form.kategori_id) {
                        this.errors.kategori_id = 'Category is required';
                    }
                    break;

                case 'deskripsi':
                    if (!this.form.deskripsi.trim()) {
                        this.errors.deskripsi = 'Description is required';
                    } else if (this.form.deskripsi.length > 500) {
                        this.errors.deskripsi = 'Description cannot exceed 500 characters';
                    }
                    break;

                case 'harga':
                    if (!this.form.harga || this.form.harga <= 0) {
                        this.errors.harga = 'Price must be greater than 0';
                    }
                    break;

                case 'stok':
                    if (!this.form.stok || this.form.stok < 0) {
                        this.errors.stok = 'Stock cannot be negative';
                    }
                    break;

                case 'TanggalKadaluarsa':
                    if (this.form.TanggalKadaluarsa) {
                        const expiryDate = new Date(this.form.TanggalKadaluarsa);
                        const today = new Date();
                        if (expiryDate <= today) {
                            this.errors.TanggalKadaluarsa = 'Expiry date must be in the future';
                        }
                    }
                    break;
            }
        },

        validateAllFields() {
            Object.keys(this.form).forEach(field => {
                this.validateField(field);
            });
        },

        canProceed() {
            if (this.step === 1) {
                return !this.errors.nama && !this.errors.kategori_id && !this.errors.deskripsi
                    && this.form.nama && this.form.kategori_id && this.form.deskripsi;
            } else if (this.step === 2) {
                return !this.errors.harga && !this.errors.stok
                    && this.form.harga && this.form.stok >= 0;
            }
            return true;
        },

        isFormValid() {
            return Object.keys(this.errors).length === 0 && this.canProceed();
        },

        nextStep() {
            this.validateAllFields();
            if (this.canProceed() && this.step < 3) {
                this.step++;
            }
        },

        previousStep() {
            if (this.step > 1) {
                this.step--;
            }
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(value);
        },

        getStockStatus(stock) {
            if (stock < 10) return 'Low Stock';
            if (stock < 50) return 'Medium Stock';
            return 'Good Stock';
        },

        submitForm() {
            this.isSubmitting = true;
            this.validateAllFields();

            if (this.isFormValid()) {
                // Form will submit naturally
                return true;
            } else {
                this.isSubmitting = false;
                // Show validation errors
                this.step = 1; // Go back to first step with errors
                return false;
            }
        }
    }));
});
</script>
```

## 🛠️ **Latihan Praktis**

### **1. Design System Implementation**

Implementasikan comprehensive design system:

```scss
// Create design tokens
// Build component library
// Implement responsive utilities
// Setup accessibility features
```

### **2. Interactive Component Development**

Buat advanced interactive components:

```javascript
// Alpine.js components
// Form validation
// Dynamic content loading
// Real-time updates
```

### **3. User Experience Optimization**

Optimasi user experience flows:

```html
<!-- Loading states -->
<!-- Error handling -->
<!-- Progressive enhancement -->
<!-- Performance optimization -->
```

---

**💡 Kesimpulan:** Implementasi UI/UX di ApotekPro mendemonstrasikan modern web design principles dengan focus pada accessibility, responsiveness, dan user experience yang optimal melalui systematic design approach dan interactive components.

**🎯 Poin Pembelajaran Utama:**

-   **Design System** memberikan consistency dan scalability dalam UI development
-   **Responsive Design** memastikan optimal experience di semua devices
-   **Accessibility Standards** membuat aplikasi inclusive untuk semua users
-   **Interactive Components** meningkatkan user engagement dan usability
-   **Performance Optimization** melalui efficient CSS dan progressive enhancement

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedRedirect
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // If user is trying to access dashboard, redirect based on role
            if ($request->routeIs('dashboard')) {
                switch ($user->role) {
                    case 'admin':
                    case 'pharmacist':
                        // Admin and pharmacist go to admin dashboard
                        return $next($request);
                    case 'customer':
                        // Customer goes to customer dashboard
                        return redirect()->route('customer.dashboard');
                    default:
                        // Unknown role, redirect to catalog
                        return redirect()->route('customer.catalog.index');
                }
            }
            
            // If customer tries to access admin routes, redirect to customer dashboard
            if ($user->role === 'customer' && $this->isAdminRoute($request)) {
                return redirect()->route('customer.dashboard')
                    ->with('error', 'You do not have permission to access that page.');
            }
            
            // If admin/pharmacist tries to access customer routes, redirect to admin dashboard
            if (in_array($user->role, ['admin', 'pharmacist']) && $this->isCustomerRoute($request)) {
                return redirect()->route('dashboard')
                    ->with('error', 'Access denied. Customer area only.');
            }
        }
        
        return $next($request);
    }
    
    /**
     * Check if the current route is an admin route.
     */
    private function isAdminRoute(Request $request): bool
    {
        $adminRoutes = [
            'drugs.*',
            'suppliers.*', 
            'customers.*',
            'purchases.*',
            'reports.*',
            'sales.*'
        ];
        
        foreach ($adminRoutes as $pattern) {
            if ($request->routeIs($pattern)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check if the current route is a customer route.
     */
    private function isCustomerRoute(Request $request): bool
    {
        $customerRoutes = [
            'customer.dashboard',
            'customer.cart.*',
            'customer.orders.*'
        ];
        
        foreach ($customerRoutes as $pattern) {
            if ($request->routeIs($pattern)) {
                return true;
            }
        }
        
        return false;
    }
}

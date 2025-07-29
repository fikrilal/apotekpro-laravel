<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Cart;
use App\Models\Drug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the customer dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check if user has customer role
        if ($user->role !== 'customer') {
            return redirect()->route('dashboard')->with('error', 'Access denied. Customer area only.');
        }
        
        // Get customer code
        $customerCode = 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
        
        // Get recent orders
        $recentOrders = Sale::with(['saleDetails.drug'])
            ->where('KdPelanggan', $customerCode)
            ->orderBy('TglNota', 'desc')
            ->limit(5)
            ->get();
        
        // Get cart items count
        $cartItemsCount = Cart::where('user_id', $user->id)->sum('qty');
        
        // Get total orders count
        $totalOrders = Sale::where('KdPelanggan', $customerCode)->count();
        
        // Get featured/popular drugs (most ordered)
        $featuredDrugs = Drug::active()
            ->withCount(['saleDetails'])
            ->orderBy('sale_details_count', 'desc')
            ->limit(6)
            ->get();
        
        return view('customer.dashboard', compact(
            'recentOrders', 
            'cartItemsCount', 
            'totalOrders', 
            'featuredDrugs'
        ));
    }
}

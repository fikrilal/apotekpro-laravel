<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Customer;
use App\Models\Drug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Show checkout page.
     */
    public function checkout()
    {
        // Check if user has customer role
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')->with('error', 'Access denied. Customer area only.');
        }
        
        $cartItems = Cart::getCartItems(Auth::id());
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.catalog.index')
                           ->with('error', 'Your cart is empty!');
        }
        
        $cartTotal = Cart::getCartTotal(Auth::id());
        
        // Get or create customer record
        $user = Auth::user();
        $customer = Customer::where('KdPelanggan', 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT))->first();
        
        if (!$customer) {
            $customer = Customer::create([
                'KdPelanggan' => 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'NmPelanggan' => $user->name,
                'Alamat' => $user->email, // Temporary until we have proper address
                'Kota' => 'Online',
                'Telpon' => $user->email,
            ]);
        }
        
        return view('customer.orders.checkout', compact('cartItems', 'cartTotal', 'customer'));
    }
    
    /**
     * Process the order.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string|max:255',
            'catatan' => 'nullable|string|max:500',
        ]);
        
        $cartItems = Cart::getCartItems(Auth::id());
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.catalog.index')
                           ->with('error', 'Your cart is empty!');
        }
        
        DB::beginTransaction();
        
        try {
            // Check stock availability again
            foreach ($cartItems as $item) {
                $drug = Drug::findOrFail($item->KdObat);
                if ($drug->Stok < $item->qty) {
                    throw new \Exception("Insufficient stock for {$drug->NmObat}. Available: {$drug->Stok}");
                }
            }
            
            // Get or create customer
            $user = Auth::user();
            $customer = Customer::where('KdPelanggan', 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT))->first();
            
            if (!$customer) {
                $customer = Customer::create([
                    'KdPelanggan' => 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'NmPelanggan' => $user->name,
                    'Alamat' => $request->alamat_pengiriman,
                    'Kota' => 'Online',
                    'Telpon' => $user->email,
                ]);
            }
            
            // Generate sale number
            $saleNumber = 'ORD' . date('Ymd') . str_pad(Sale::whereDate('TglNota', today())->count() + 1, 4, '0', STR_PAD_LEFT);
            
            // Calculate total amount first
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $totalAmount += $item->subtotal;
            }
            
            // Create sale record with total
            $sale = Sale::create([
                'Nota' => $saleNumber,
                'TglNota' => now(),
                'KdPelanggan' => $customer->KdPelanggan,
                'Total' => $totalAmount,
                'Diskon' => 0,
            ]);
            
            // Create sale details and update stock
            foreach ($cartItems as $item) {
                $drug = Drug::findOrFail($item->KdObat);
                
                // Create sale detail with price
                SaleDetail::create([
                    'Nota' => $sale->Nota,
                    'KdObat' => $item->KdObat,
                    'Jumlah' => $item->qty,
                    'HargaJual' => $drug->HargaJual,
                ]);
                
                // Update drug stock
                $drug->decrement('Stok', $item->qty);
            }
            
            // Clear the cart
            Cart::clearCart(Auth::id());
            
            DB::commit();
            
            return redirect()->route('customer.orders.show', $sale->Nota)
                           ->with('success', 'Order placed successfully! Order number: ' . $sale->Nota);
                           
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                           ->with('error', 'Failed to process order: ' . $e->getMessage())
                           ->withInput();
        }
    }
    
    /**
     * Show order details.
     */
    public function show($orderNumber)
    {
        $user = Auth::user();
        $customerCode = 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
        
        $sale = Sale::with(['saleDetails.drug', 'customer'])
                   ->where('Nota', $orderNumber)
                   ->where('KdPelanggan', $customerCode)
                   ->firstOrFail();
        
        return view('customer.orders.show', compact('sale'));
    }
    
    /**
     * Show order history.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check if user has customer role
        if ($user->role !== 'customer') {
            return redirect()->route('dashboard')->with('error', 'Access denied. Customer area only.');
        }
        
        $customerCode = 'CUST' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
        
        $orders = Sale::with(['saleDetails'])
                     ->where('KdPelanggan', $customerCode)
                     ->orderBy('TglNota', 'desc')
                     ->paginate(10);
        
        return view('customer.orders.index', compact('orders'));
    }
}

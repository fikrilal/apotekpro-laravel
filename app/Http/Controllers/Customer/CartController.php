<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Drug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        // Check if user has customer role
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('dashboard')->with('error', 'Access denied. Customer area only.');
        }
        
        $cartItems = Cart::getCartItems(Auth::id());
        $cartTotal = Cart::getCartTotal(Auth::id());
        
        return view('customer.cart.index', compact('cartItems', 'cartTotal'));
    }
    
    /**
     * Add item to cart.
     */
    public function add(Request $request)
    {
        $request->validate([
            'drug_id' => 'required|exists:tabel_obat,KdObat',
            'qty' => 'required|integer|min:1',
        ]);
        
        $drug = Drug::findOrFail($request->drug_id);
        
        // Check if drug is active and has enough stock
        if (!$drug->Status === 'Aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Drug is not available.'
            ]);
        }
        
        if ($drug->Stok < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available. Available: ' . $drug->Stok
            ]);
        }
        
        // Check if item already exists in cart
        $cartItem = Cart::where('user_id', Auth::id())
                       ->where('KdObat', $request->drug_id)
                       ->first();
        
        if ($cartItem) {
            // Update quantity
            $newQty = $cartItem->qty + $request->qty;
            
            if ($drug->Stok < $newQty) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock available. Available: ' . $drug->Stok . ', In cart: ' . $cartItem->qty
                ]);
            }
            
            $cartItem->update(['qty' => $newQty]);
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => Auth::id(),
                'KdObat' => $request->drug_id,
                'qty' => $request->qty,
                'harga' => $drug->HargaJual,
            ]);
        }
        
        $cartCount = Cart::where('user_id', Auth::id())->sum('qty');
        
        return response()->json([
            'success' => true,
            'message' => 'Item added to cart successfully!',
            'cart_count' => $cartCount
        ]);
    }
    
    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $id)
    {
        \Log::info('Cart update request received', [
            'id' => $id,
            'qty' => $request->qty,
            'user_id' => Auth::id()
        ]);
        
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);
        
        $cartItem = Cart::where('user_id', Auth::id())
                       ->where('id', $id)
                       ->firstOrFail();
        
        $drug = $cartItem->drug;
        
        if ($drug->Stok < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available. Available: ' . $drug->Stok
            ]);
        }
        
        $cartItem->update(['qty' => $request->qty]);
        
        \Log::info('Cart item updated successfully', [
            'id' => $id,
            'new_qty' => $request->qty,
            'subtotal' => $cartItem->subtotal
        ]);
        
        return response()->json([
            'success' => true,
            'subtotal' => $cartItem->subtotal,
            'cart_total' => Cart::getCartTotal(Auth::id())
        ]);
    }
    
    /**
     * Remove item from cart.
     */
    public function remove($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())
                       ->where('id', $id)
                       ->firstOrFail();
        
        $cartItem->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
            'cart_total' => Cart::getCartTotal(Auth::id())
        ]);
    }
    
    /**
     * Clear entire cart.
     */
    public function clear()
    {
        Cart::clearCart(Auth::id());
        
        return redirect()->route('customer.cart.index')
                        ->with('success', 'Cart cleared successfully!');
    }
    
    /**
     * Get cart count for AJAX requests.
     */
    public function count()
    {
        $count = Cart::where('user_id', Auth::id())->sum('qty');
        
        return response()->json(['count' => $count]);
    }
}

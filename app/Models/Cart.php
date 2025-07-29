<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'keranjang';
    
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'KdObat',
        'qty',
        'harga',
    ];
    
    /**
     * Get the user that owns the cart item.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the drug associated with this cart item.
     */
    public function drug()
    {
        return $this->belongsTo(Drug::class, 'KdObat', 'KdObat');
    }
    
    /**
     * Get the subtotal for this cart item.
     */
    public function getSubtotalAttribute()
    {
        return $this->qty * $this->harga;
    }
    
    /**
     * Get cart items for a user.
     */
    public static function getCartItems($userId)
    {
        return static::with('drug')
            ->where('user_id', $userId)
            ->get();
    }
    
    /**
     * Get cart total for a user.
     */
    public static function getCartTotal($userId)
    {
        return static::where('user_id', $userId)
            ->get()
            ->sum('subtotal');
    }
    
    /**
     * Clear cart for a user.
     */
    public static function clearCart($userId)
    {
        return static::where('user_id', $userId)->delete();
    }
}

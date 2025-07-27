<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'pembelian';
    
    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'Nota';
    
    /**
     * Indicates if the model's primary key is auto-incrementing.
     */
    public $incrementing = false;
    
    /**
     * The data type of the primary key.
     */
    protected $keyType = 'string';
    
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'Nota',
        'TglNota',
        'KdSupplier',
        'Diskon',
    ];
    
    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'TglNota' => 'date',
        'Diskon' => 'decimal:2',
    ];
    
    /**
     * Get the supplier for this purchase.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'KdSupplier', 'KdSupplier');
    }
    
    /**
     * Get the purchase details for this purchase.
     */
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class, 'Nota', 'Nota');
    }
    
    /**
     * Calculate the total amount for this purchase.
     */
    public function getTotalAmountAttribute()
    {
        $subtotal = $this->purchaseDetails->sum(function ($detail) {
            return $detail->Jumlah * $detail->drug->HargaBeli;
        });
        
        return $subtotal - $this->Diskon;
    }
}

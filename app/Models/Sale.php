<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'penjualan';
    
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
        'KdPelanggan',
        'Total',
        'Diskon',
    ];
    
    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'TglNota' => 'date',
        'Total' => 'decimal:2',
        'Diskon' => 'decimal:2',
    ];
    
    /**
     * Get the customer that made this sale.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'KdPelanggan', 'KdPelanggan');
    }
    
    /**
     * Get the sale details for this sale.
     */
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class, 'Nota', 'Nota');
    }
    
    /**
     * Calculate the total amount for this sale.
     */
    public function getTotalAmountAttribute()
    {
        $subtotal = $this->saleDetails->sum(function ($detail) {
            return $detail->Jumlah * $detail->HargaJual;
        });
        
        return $subtotal - ($this->Diskon ?? 0);
    }
}

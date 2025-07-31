<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drug extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'tabel_obat';
    
    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'KdObat';
    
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
        'KdObat',
        'NmObat',
        'Jenis',
        'Satuan',
        'HargaBeli',
        'HargaJual',
        'Stok',
        'KdSupplier',
        'img',
        'status',
        'TanggalKadaluarsa',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'HargaBeli' => 'decimal:2',
        'HargaJual' => 'decimal:2',
        'Stok' => 'integer',
        'TanggalKadaluarsa' => 'date',
    ];    /**
     * Get the supplier that supplies this drug.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'KdSupplier', 'KdSupplier');
    }
    
    /**
     * Get the sale details for this drug.
     */
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class, 'KdObat', 'KdObat');
    }
    
    /**
     * Get the purchase details for this drug.
     */
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class, 'KdObat', 'KdObat');
    }
    
    /**
     * Scope a query to only include active drugs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    
    /**
     * Scope a query to only include low stock drugs.
     */
    public function scopeLowStock($query, $threshold = 10)
    {
        return $query->where('Stok', '<=', $threshold);
    }

    /**
     * Scope a query to only include expired drugs.
     */
    public function scopeExpired($query)
    {
        return $query->where('TanggalKadaluarsa', '<', now());
    }

    /**
     * Scope a query to only include drugs expiring soon (within 30 days).
     */
    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereBetween('TanggalKadaluarsa', [now(), now()->addDays($days)]);
    }
}

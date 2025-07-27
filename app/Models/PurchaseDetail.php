<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'pembelian_detail';
    
    /**
     * The primary key is composite, so we'll handle it differently.
     */
    protected $primaryKey = ['Nota', 'KdObat'];
    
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
        'KdObat',
        'Jumlah',
    ];
    
    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'Jumlah' => 'integer',
    ];
    
    /**
     * Get the purchase that owns this detail.
     */
    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'Nota', 'Nota');
    }
    
    /**
     * Get the drug for this purchase detail.
     */
    public function drug()
    {
        return $this->belongsTo(Drug::class, 'KdObat', 'KdObat');
    }
    
    /**
     * Calculate the line total for this purchase detail.
     */
    public function getLineTotalAttribute()
    {
        return $this->Jumlah * $this->drug->HargaBeli;
    }
}

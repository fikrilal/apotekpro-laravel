<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'tabel_supplier';
    
    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'KdSupplier';
    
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
        'KdSupplier',
        'NmSupplier',
        'Alamat',
        'Kota',
        'Telpon',
    ];
    
    /**
     * Get the drugs supplied by this supplier.
     */
    public function drugs()
    {
        return $this->hasMany(Drug::class, 'KdSupplier', 'KdSupplier');
    }
    
    /**
     * Get the purchases from this supplier.
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'KdSupplier', 'KdSupplier');
    }
}

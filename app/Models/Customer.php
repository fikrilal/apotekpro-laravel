<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     */
    protected $table = 'tabel_pelanggan';
    
    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'KdPelanggan';
    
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
        'KdPelanggan',
        'NmPelanggan',
        'Alamat',
        'Kota',
        'Telpon',
    ];
    
    /**
     * Get the sales for this customer.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class, 'KdPelanggan', 'KdPelanggan');
    }
}

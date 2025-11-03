<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $table = 'product'; // Nama tabel di database
    protected $fillable = [
        'product_name',
        'unit',
        'desc',
        'barang_masuk',
        'stock',
        'supplier',
    ];

}

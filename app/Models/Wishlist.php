<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = [
    'nama_barang', 
    'harga_target', 
    'tabungan_saat_ini', 
    'kategori'
    ];
}

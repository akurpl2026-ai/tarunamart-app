<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['kode_barang', 'nama_barang', 'kategori', 'harga', 'stok'];

    // Satu barang punya banyak foto
    public function photos()
    {
        return $this->hasMany(ProductPhoto::class);
    }
}

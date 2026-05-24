<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPhoto extends Model
{
    protected $fillable = ['product_id', 'foto_path'];

    // Banyak foto dimiliki oleh satu barang
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
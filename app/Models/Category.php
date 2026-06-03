<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function products()
    {
        // Satu Kategori memiliki banyak Produk (hasMany)
        return $this->hasMany(Product::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    // Kolom-kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'product_id',
        'image_path',
        'is_primary',
        'sort_order',
    ];

    // Opsional: Pastikan is_primary dibaca sebagai boolean (true/false)
    protected $casts = [
        'is_primary' => 'boolean',
    ];

    // Relasi balik (Belongs To) ke Model Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

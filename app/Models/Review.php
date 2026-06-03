<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // 1. Beri izin kolom-kolom ini untuk diisi otomatis
    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'rating',
        'comment',
    ];

    // 2. Relasi: Satu ulasan dimiliki oleh satu pembeli
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 3. Relasi: Satu ulasan ditujukan untuk satu produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 4. Relasi: Satu ulasan terikat pada satu pesanan spesifik
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

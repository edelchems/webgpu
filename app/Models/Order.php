<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI
    protected $guarded = ['id'];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Alamat
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    // Relasi ke Item Pesanan
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // BERITAHU LARAVEL BAHWA INI ADALAH ARRAY/JSON
    protected $casts = [
        'items_snapshot' => 'array',
        'user_snapshot' => 'array',
        'paid_at' => 'datetime',
    ];


    // Pesanan memiliki banyak ulasan
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }
}

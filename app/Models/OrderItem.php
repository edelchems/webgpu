<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI
    protected $guarded = ['id'];

    // TAMBAHKAN CASTING JSON INI
    protected $casts = [
        'product_data' => 'array',
    ];

    // Relasi ke Pesanan Induk
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke Produk Asli
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke tabel pivot: Item pesanan ini dikerjakan oleh staf siapa saja?
    public function assignedStaff()
    {
        return $this->belongsToMany(Staff::class, 'order_item_staff', 'order_item_id', 'staff_id')
            ->withPivot('points_earned')
            ->withTimestamps();
    }

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function variation()
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }

    public function staff()
    {
        // Asumsi model Anda bernama Staff
        return $this->belongsToMany(\App\Models\Staff::class, 'order_item_staff', 'order_item_id', 'staff_id')
            ->withPivot('percentage', 'points_earned')
            ->withTimestamps();
    }
}

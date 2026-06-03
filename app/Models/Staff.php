<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff'; // Beri tahu Laravel nama tabelnya yang spesifik
    protected $fillable = ['business_unit_id', 'user_id', 'name', 'is_active'];

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->belongsToMany(OrderItem::class, 'order_item_staff', 'staff_id', 'order_item_id')
            ->withPivot('points_earned')
            ->withTimestamps();
    }
}

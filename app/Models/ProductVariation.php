<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_price_range' => 'boolean',
        'price' => 'integer',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'stock' => 'integer',
        'reward_points' => 'integer',
        'product_id' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

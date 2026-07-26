<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreDeliveryRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_unit_id',
        'min_distance',
        'max_distance',
        'price',
    ];

    // Konversi tipe data
    protected $casts = [
        'min_distance' => 'decimal:2',
        'max_distance' => 'decimal:2',
        'price' => 'integer',
    ];

    // Relasi kembali ke Unit Usaha
    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }
}

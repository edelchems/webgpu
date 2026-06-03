<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessUnitType extends Model
{
    protected $guarded = ['id'];

    // Relasi ke Unit Usaha (1 Jenis Usaha bisa dimiliki banyak Unit Usaha)
    public function businessUnits()
    {
        return $this->hasMany(BusinessUnit::class);
    }
}

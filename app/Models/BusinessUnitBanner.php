<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessUnitBanner extends Model
{
    //
    protected $fillable = ['business_unit_id', 'image_path'];

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }
}

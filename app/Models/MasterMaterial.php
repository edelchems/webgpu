<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterMaterial extends Model
{
    //
    protected $fillable = ['item_name', 'specification', 'unit_price', 'unit','reference_link'];

    protected $casts = [
        'unit_price' => 'integer',
    ];
}

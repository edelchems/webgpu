<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cashier extends Model
{
    //
    use HasFactory;

    protected $fillable = ['business_unit_id', 'user_id', 'name', 'email', 'is_active'];

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

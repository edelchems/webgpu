<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GugusTransaction extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'gugus_account_id',
        'type',
        'amount',
        'description',
        'balance_after',
        'reference_type',
        'reference_id',
        'created_by'
    ];

    protected $casts = [
        'amount' => 'integer',
        'balance_after' => 'integer',
    ];

    public function account()
    {
        return $this->belongsTo(GugusAccount::class, 'gugus_account_id');
    }

    // TAMBAHKAN INI:
    public function updater()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

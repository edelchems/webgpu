<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_unit_id',
        'type',
        'amount',
        'description',
        'balance_after',
        'reference_type',
        'reference_id',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'integer',
        'balance_after' => 'integer',
    ];

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    // Relasi ke tabel user (siapa yang menginput)
    public function updater()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

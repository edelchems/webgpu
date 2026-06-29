<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class MaterialRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_request_id',
        'item_name',
        'specification',
        'qty',
        'unit',
        'unit_price',
        'total_price',
        'reference_link',
    ];

    protected $casts = [
        'material_request_id' => 'integer',
        'qty' => 'integer',
        'unit_price' => 'integer',
        'total_price' => 'integer',
    ];

    // Relasi balik ke Dokumen Induk (1 Barang DIMILIKI OLEH 1 Pengajuan)
    public function materialRequest()
    {
        return $this->belongsTo(MaterialRequest::class, 'material_request_id');
    }
}
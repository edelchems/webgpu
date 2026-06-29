<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_unit_id',
        'status',
        'notes',
        'receipt_file',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'business_unit_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    // Relasi ke tabel item barang (1 Pengajuan punya BANYAK Barang)
    public function items()
    {
        return $this->hasMany(MaterialRequestItem::class, 'material_request_id');
    }

    // Relasi ke Unit Usaha
    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class, 'business_unit_id');
    }

    // Relasi ke User
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
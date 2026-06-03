<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class BusinessUnit extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'faqs' => 'array',
            'operating_hours' => 'array',
        ];
    }

    public function operators()
    {
        // Mengambil user yang terhubung melalui tabel pivot
        return $this->belongsToMany(User::class, 'business_unit_user');
    }

    public function banners()
    {
        return $this->hasMany(BusinessUnitBanner::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Accessor pintar untuk mengecek status toko saat ini
    public function getIsOpenNowAttribute()
    {
        // 1. Jika operator mematikan toko secara manual (misal: sedang libur dadakan)
        if (!$this->is_manual_open) {
            return false;
        }

        // 2. Jika jam operasional belum diatur, anggap toko selalu buka 24 jam
        if (!$this->open_time || !$this->close_time) {
            return true;
        }

        // 3. Cek jam saat ini (Waktu server)
        $now = \Carbon\Carbon::now()->format('H:i:s');

        return $now >= $this->open_time && $now <= $this->close_time;
    }

    public function getFullStoreAddressAttribute()
    {
        $parts = array_filter([
            $this->store_address,
            $this->store_district,
            $this->store_city,
            $this->store_province,
            $this->store_postal_code
        ]);

        return implode(', ', $parts);
    }

    public function type()
    {
        return $this->belongsTo(BusinessUnitType::class, 'business_unit_type_id');
    }

    public function cashiers()
    {
        return $this->hasMany(Cashier::class);
    }

    // Relasi ke tabel staff lapangan
    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
}

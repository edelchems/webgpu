<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GugusLeader extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'period_name', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi ke data User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Fungsi praktis untuk mengaktifkan ketua ini dan otomatis menonaktifkan yang lain
     */
    public function makeActive()
    {
        // Nonaktifkan semua ketua yang ada
        self::query()->update(['is_active' => false]);

        // Aktifkan ketua yang dipilih ini
        $this->update(['is_active' => true]);
    }
}

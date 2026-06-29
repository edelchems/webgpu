<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'address', 'password', 'google_id', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean', // <-- Tambahkan baris ini
        ];
    }

    // 2. Tambahkan fungsi bantuan (Helper Methods) di bagian paling bawah class
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOperator()
    {
        return $this->role === 'operator';
    }

    public function isPublic()
    {
        return $this->role === 'public';
    }

    public function businessUnits()
    {
        return $this->belongsToMany(BusinessUnit::class, 'business_unit_user');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function cashiers()
    {
        return $this->hasMany(\App\Models\Cashier::class);
    }

    public function staff()
    {
        return $this->hasMany(\App\Models\Staff::class);
    }

    public function isGugusChairman()
    {
        // Cek apakah user ini terdaftar di tabel gugus_leaders dan is_active-nya true
        return \App\Models\GugusLeader::where('user_id', $this->id)
            ->where('is_active', true)
            ->exists();
    }
}

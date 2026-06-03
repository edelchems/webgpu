<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MainBanner extends Model
{
    //
    use HasFactory;

    // Izinkan Laravel menyimpan data ke semua kolom, kecuali kolom 'id'
    protected $guarded = ['id'];
}

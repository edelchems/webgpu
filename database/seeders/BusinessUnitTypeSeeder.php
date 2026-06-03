<?php

namespace Database\Seeders;

use App\Models\BusinessUnitType;
use Illuminate\Database\Seeder;

class BusinessUnitTypeSeeder extends Seeder
{
    public function run()
    {
        $types = [
            ['name' => 'Gugus Pengelola Usaha (GPU)', 'fee_percentage' => 5.00],
            ['name' => 'UMKM Umum', 'fee_percentage' => 10.00],
            ['name' => 'Pegawai / Dosen', 'fee_percentage' => 7.00],
            ['name' => 'Mahasiswa', 'fee_percentage' => 5.00],
            ['name' => 'Mitra Eksternal', 'fee_percentage' => 12.00],
        ];

        foreach ($types as $type) {
            BusinessUnitType::firstOrCreate(['name' => $type['name']], $type);
        }
    }
}
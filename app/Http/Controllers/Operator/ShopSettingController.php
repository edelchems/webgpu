<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;

use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class ShopSettingController extends Controller
{
    // Tangkap data model BusinessUnit langsung dari URL
    public function edit(BusinessUnit $unit)
    {
        // PROTEKSI KEAMANAN PENTING:
        // Pastikan operator yang sedang login BENAR-BENAR berhak mengelola unit ini.
        // Asumsi: Relasi antara user dan business_unit diatur lewat fungsi 'businessUnits'
        // Jika Anda memakai relasi belongsToMany atau hasMany:
        /*
        $isAuthorized = auth()->user()->businessUnits->contains($unit->id);
        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki akses ke pengaturan unit usaha ini.');
        }
        */

        return view('operator.shop.settings', compact('unit'));
    }

    // Tangkap juga data BusinessUnit di fungsi update
    public function update(Request $request, BusinessUnit $unit)
    {
        // Proteksi keamanan (Opsional jika sudah dibungkus middleware)

        $validated = $request->validate([
            'is_manual_open' => 'required|boolean',
            'store_phone' => 'nullable|string|max:20',

            // Validasi Alamat Baru
            'store_address' => 'nullable|string|max:500',
            'store_province' => 'nullable|string|max:100',
            'store_city' => 'nullable|string|max:100',
            'store_district' => 'nullable|string|max:100',
            'store_postal_code' => 'nullable|string|max:20',
            'store_map_link' => 'nullable|url|max:1000',

            // Validasi Jadwal Harian (Array)
            'operating_hours' => 'nullable|array',
            'operating_hours.*.open' => 'nullable|date_format:H:i',
            'operating_hours.*.close' => 'nullable|date_format:H:i',

            'is_cod_enabled' => 'required|boolean',
        ]);

        // Proses Rakit Jadwal Harian (Senin - Minggu)
        $schedule = [];
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        foreach ($days as $day) {
            // Cek apakah checkbox "Buka" dicentang untuk hari ini
            $isOpen = $request->has("operating_hours.{$day}.is_open");

            $schedule[$day] = [
                'is_open' => $isOpen,
                'open' => $isOpen ? $request->input("operating_hours.{$day}.open") : null,
                'close' => $isOpen ? $request->input("operating_hours.{$day}.close") : null,
            ];
        }

        // Timpa array hasil rakitan ke dalam data yang divalidasi
        $validated['operating_hours'] = $schedule;

        // Simpan ke database
        $unit->update($validated);

        
        return back()->with('success', 'Pengaturan toko dan jadwal operasional berhasil diperbarui!');
    }
}

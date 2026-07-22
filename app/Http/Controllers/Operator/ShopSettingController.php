<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class ShopSettingController extends Controller
{
    public function edit(BusinessUnit $unit)
    {
        // PROTEKSI KEAMANAN PENTING:
        /*
        $isAuthorized = auth()->user()->businessUnits->contains($unit->id);
        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki akses ke pengaturan unit usaha ini.');
        }
        */

        // --- TAMBAHAN UNTUK FITUR PETA ---
        $lat = $unit->latitude ?? '';
        $lng = $unit->longitude ?? '';

        // Asumsi limit map (Bisa Anda sesuaikan dengan logic kuota operator jika ada)
        $canUseMap = true;
        $todayUsage = 0;
        $monthUsage = 0;
        // ---------------------------------

        return view('operator.shop.settings', compact('unit', 'lat', 'lng', 'canUseMap', 'todayUsage', 'monthUsage'));
    }

   public function update(Request $request, BusinessUnit $unit)
    {
        $validated = $request->validate([
            'is_manual_open' => 'required|boolean',
            'store_phone' => 'nullable|string|max:20',

            // Validasi Alamat
            'store_address' => 'nullable|string|max:500',
            'store_province' => 'nullable|string|max:100',
            'store_city' => 'nullable|string|max:100',
            'store_district' => 'nullable|string|max:100',
            'store_postal_code' => 'nullable|string|max:20',
            
            // store_map_link dihapus dari sini karena akan di-generate otomatis

            // --- KORDINAT BARU ---
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',

            // Validasi Jadwal Harian (Array)
            'operating_hours' => 'nullable|array',
            'operating_hours.*.open' => 'nullable|date_format:H:i',
            'operating_hours.*.close' => 'nullable|date_format:H:i',

            'is_cod_enabled' => 'required|boolean',
        ]);

        // 1. OTOMATISASI LINK GOOGLE MAPS
        if (!empty($validated['latitude']) && !empty($validated['longitude'])) {
            $validated['store_map_link'] = "https://www.google.com/maps?q=" . $validated['latitude'] . "," . $validated['longitude'];
        } else {
            $validated['store_map_link'] = null;
        }

        // 2. Proses Rakit Jadwal Harian (Senin - Minggu)
        $schedule = [];
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        foreach ($days as $day) {
            $isOpen = $request->has("operating_hours.{$day}.is_open");

            $schedule[$day] = [
                'is_open' => $isOpen,
                'open' => $isOpen ? $request->input("operating_hours.{$day}.open") : null,
                'close' => $isOpen ? $request->input("operating_hours.{$day}.close") : null,
            ];
        }

        $validated['operating_hours'] = $schedule;

        // 3. Simpan ke database
        $unit->update($validated);

        return back()->with('success', 'Pengaturan toko dan lokasi berhasil diperbarui!');
    }
}

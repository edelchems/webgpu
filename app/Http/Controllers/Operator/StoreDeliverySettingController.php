<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;

class StoreDeliverySettingController extends Controller
{
    /**
     * Menyimpan pengaturan pengiriman dan tarif bertingkat
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input dari form
        $validated = $request->validate([
            // Validasi untuk tabel business_units
            'is_store_delivery_active' => 'boolean',
            'max_delivery_distance'    => 'nullable|numeric|min:0',

            // Validasi untuk tabel store_delivery_rates (format array)
            'rates'                    => 'nullable|array',
            'rates.*.min_distance'     => 'required|numeric|min:0',
            'rates.*.max_distance'     => 'required|numeric|gt:rates.*.min_distance', // max harus lebih besar dari min
            'rates.*.price'            => 'required|integer|min:0',
        ], [
            // Kustomisasi pesan error agar mudah dipahami
            'rates.*.max_distance.gt' => 'Jarak maksimal harus lebih besar dari jarak minimal.',
        ]);

        $businessUnit = BusinessUnit::findOrFail($id);

        // Gunakan DB Transaction agar jika terjadi error di tengah jalan, 
        // data tidak tersimpan setengah-setengah.
        try {
            DB::beginTransaction();

            // 2. Update status & jarak maksimal di tabel business_units
            $businessUnit->update([
                'is_store_delivery_active' => $request->has('is_store_delivery_active') ? $request->is_store_delivery_active : false,
                'max_delivery_distance'    => $request->max_delivery_distance,
            ]);

            // 3. Sinkronisasi Tarif
            // Hapus semua tarif lama milik unit usaha ini terlebih dahulu
            $businessUnit->deliveryRates()->delete();

            // Masukkan tarif yang baru (jika ada)
            if (!empty($validated['rates'])) {
                $businessUnit->deliveryRates()->createMany($validated['rates']);
            }

            DB::commit();

            // Sesuaikan balasan ini, apakah Anda menggunakan API (JSON) atau Blade (Redirect)
            return redirect()->back()->with('success', 'Pengaturan pengiriman toko berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnitType;
use Illuminate\Http\Request;

class BusinessUnitTypeController extends Controller
{
    // 1. Menampilkan Daftar Master Data
    public function index()
    {
        // withCount untuk menghitung ada berapa unit usaha di masing-masing tipe
        $types = BusinessUnitType::withCount('businessUnits')->latest()->get();
        return view('admin.business_unit_types.index', compact('types'));
    }

    // 2. Form Tambah Data Baru
    public function create()
    {
        return view('admin.business_unit_types.create');
    }

    // 3. Menyimpan Data Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:business_unit_types,name',
            'fee_percentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string', // <-- TAMBAHKAN INI
        ]);

        BusinessUnitType::create($validated);

        return redirect()->route('admin.business-unit-types.index')->with('success', 'Master data jenis usaha berhasil ditambahkan!');
    }

    // 4. Form Edit Data
    public function edit(BusinessUnitType $businessUnitType)
    {

        return view('admin.business_unit_types.edit', compact('businessUnitType'));
    }

    // 5. Menyimpan Perubahan Data
    public function update(Request $request, BusinessUnitType $businessUnitType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:business_unit_types,name,' . $businessUnitType->id,
            'fee_percentage' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string', // <-- TAMBAHKAN INI
        ]);

        $businessUnitType->update($validated);

        return redirect()->route('admin.business-unit-types.index')->with('success', 'Data jenis usaha berhasil diperbarui!');
    }

    // 6. Menghapus Data
    public function destroy(BusinessUnitType $businessUnitType)
    {
        // Proteksi: Jangan hapus jika ada unit usaha yang memakai tipe ini
        if ($businessUnitType->business_units_count > 0 || $businessUnitType->businessUnits()->exists()) {
            return back()->with('error', 'Gagal dihapus! Jenis usaha ini sedang digunakan oleh satu atau lebih Unit Usaha.');
        }

        $businessUnitType->delete();
        return back()->with('success', 'Master data jenis usaha berhasil dihapus.');
    }
}

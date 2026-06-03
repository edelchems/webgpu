<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\BusinessUnitType;

class BusinessUnitController extends Controller
{
    //
    public function index(Request $request)
    {

        $query = BusinessUnit::withCount('operators');

        // Fitur Pencarian berdasarkan nama atau singkatan
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('abbreviation', 'like', '%' . $request->search . '%');
        }

        $businessUnits = $query->latest()->paginate(10)->withQueryString();

        return view('business_units.index', compact('businessUnits'));
    }

    public function create()
    {
        $types = BusinessUnitType::all();
        return view('business_units.create', compact('types'));
    }

    public function store(Request $request)
    {
        // Validasi data unit usaha
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'abbreviation' => 'required|string|max:20|unique:business_units,abbreviation',
            'business_field' => 'required|string|max:100',
            'description' => 'nullable|string',
            'business_unit_type_id' => 'required|exists:business_unit_types,id',
        ]);

        // Simpan ke database
        \App\Models\BusinessUnit::create($validated);

        return redirect()->route('business-units.index')
            ->with('success', 'Unit usaha baru berhasil didaftarkan.');
    }

    public function edit($id)
    {
        // Cari data berdasarkan ID, jika tidak ada akan muncul error 404
        $businessUnit = \App\Models\BusinessUnit::findOrFail($id);
        $types = BusinessUnitType::all();

        return view('business_units.edit', compact('businessUnit', 'types'));
    }

    public function update(Request $request, $id)
    {
        $businessUnit = \App\Models\BusinessUnit::findOrFail($id);

        // Validasi data (Perhatikan baris abbreviation)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            // Abaikan aturan 'unique' untuk ID yang sedang diedit ini
            'abbreviation' => 'required|string|max:20|unique:business_units,abbreviation,' . $id,
            'business_field' => 'required|string|max:100',
            'description' => 'nullable|string',
            'business_unit_type_id' => 'required|exists:business_unit_types,id',
        ]);

        // Update data di database
        $businessUnit->update($validated);

        return redirect()->route('business-units.index')
            ->with('success', 'Data unit usaha berhasil diperbarui.');
    }


    public function manageOperators($id)
    {
        $unit = BusinessUnit::with('operators')->findOrFail($id);

        // Ambil semua user yang memiliki role 'operator' untuk dipilih
        $availableOperators = \App\Models\User::where('role', 'operator')
            ->where('is_active', true)
            ->get();

        return view('business_units.operators', compact('unit', 'availableOperators'));
    }

    public function assignOperators(Request $request, $id)
    {
        $unit = BusinessUnit::findOrFail($id);

        // sync() akan otomatis menambah yang baru dan menghapus yang tidak dicentang
        $unit->operators()->sync($request->operators);

        return redirect()->route('business-units.index')
            ->with('success', 'Daftar operator unit ' . $unit->name . ' telah diperbarui.');
    }

    public function toggleStatus($id)
    {
        $unit = \App\Models\BusinessUnit::findOrFail($id);

        // Balikkan statusnya: Jika true jadi false, jika false jadi true
        $unit->update(['is_active' => !$unit->is_active]);

        $statusText = $unit->is_active ? 'diaktifkan kembali' : 'dinonaktifkan sementara';

        return back()->with('success', "Unit Usaha '{$unit->name}' berhasil {$statusText}.");
    }
}

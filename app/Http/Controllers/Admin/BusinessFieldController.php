<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessFieldController extends Controller
{
    public function index()
    {
        $fields = BusinessField::latest()->get();
        return view('admin.business_fields.index', compact('fields'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:business_fields,name',
            'description' => 'nullable|string',
        ]);

        BusinessField::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Bidang Usaha berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $field = BusinessField::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:business_fields,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $field->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Bidang Usaha berhasil diperbarui!');
    }

    public function destroy($id)
    {
        BusinessField::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Bidang Usaha berhasil dihapus!');
    }
}
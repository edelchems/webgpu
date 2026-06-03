<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessUnit;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\User::query();

        // Fitur Pencarian
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        // Pagination (10 user per halaman)
        $users = $query->latest()->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role berhasil diperbarui');
    }

    public function toggleStatus($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Status user berhasil diubah');
    }

    public function create()
    {
        // Hanya Admin yang bisa mengakses halaman ini (Opsional jika sudah pakai Middleware)
        return view('users.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,operator,public',
        ], [
            'email.unique' => 'Email ini sudah terdaftar di sistem PTM Undiksha.',
        ]);

        // 2. Simpan ke Database
        // Password diset default atau bisa dikirim via email nantinya
        \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => bcrypt('password123'), // Password default
            'is_active' => true,
        ]);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'User baru berhasil ditambahkan.');
    }

    public function businessUnits()
    {
        return $this->belongsToMany(BusinessUnit::class, 'business_unit_user');
    }
}

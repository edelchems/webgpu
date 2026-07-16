<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan Halaman Pengaturan Akun
     */
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }


    /**
     * Memperbarui Password
     */
    public function updatePassword(Request $request)
    {
        // 1. Ambil data user yang sedang login
        $user = auth()->user();

        // 2. Lakukan validasi dinamis
        $request->validate([
            // Jika user sudah punya password, wajib isi dan cek current_password.
            // Jika belum (misal dari Google), abaikan (nullable).
            'current_password' => $user->password ? ['required', 'current_password'] : ['nullable'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            // 3. Tambahkan pesan error berbahasa Indonesia agar lebih rapi
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal harus 8 karakter.'
        ]);

        // 4. Update password ke database
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // 5. Kembalikan ke halaman sebelumnya dengan session 'success' 
        // Ini akan memicu notifikasi Alpine.js yang sudah kita buat!
        return back()->with('success', $user->password ? 'Password berhasil diperbarui!' : 'Password berhasil dibuat!');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'], // Tambahkan ini
            'address' => ['nullable', 'string', 'max:500'], // Opsional untuk tab Alamat
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}

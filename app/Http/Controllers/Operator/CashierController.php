<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\User;
use App\Models\Cashier;

class CashierController extends Controller
{
    public function index(BusinessUnit $unit)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        $cashiers = $unit->cashiers;

        // Ambil semua user di sistem agar operator bisa memilihnya (bisa dimodifikasi jika ingin dibatasi)
        $users = User::orderBy('name', 'asc')->get();

        return view('operator.cashiers.index', compact('unit', 'cashiers', 'users'));
    }

    public function store(Request $request, BusinessUnit $unit)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        // 1. Cek apakah user ini PERNAH ditugaskan di unit ini (baik aktif maupun nonaktif)
        $existingCashier = $unit->cashiers()->where('user_id', $user->id)->first();

        if ($existingCashier) {
            if ($existingCashier->is_active) {
                return back()->with('error', 'Gagal! Pengguna ini sudah menjadi kasir aktif.');
            }

            // 2. Jika pernah ada tapi nonaktif, aktifkan kembali
            $existingCashier->update([
                'is_active' => true,
                'name'      => $user->name, // Update nama/email terbaru jika ada perubahan
                'email'     => $user->email,
            ]);

            return back()->with('success', 'Akses kasir berhasil diaktifkan kembali!');
        }

        // 3. Jika benar-benar baru, buat data baru
        $unit->cashiers()->create([
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'is_active' => true,
        ]);

        // Pastikan role user adalah kasir/operator agar bisa login
        if ($user->role === 'customer') {
            $user->update(['role' => 'kasir']);
        }

        return back()->with('success', 'Penugasan Kasir baru berhasil!');
    }

    // Mengubah fungsi Destroy menjadi Toggle Status (Nonaktifkan/Aktifkan)
    // Ubah parameter kedua menjadi $id
    public function destroy(BusinessUnit $unit, $id)
    {
        // 1. Keamanan: Pastikan operator berhak
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        // 2. Cari data kasir secara eksplisit agar tidak salah sasaran
        $cashier = \App\Models\Cashier::findOrFail($id);

        // 3. Balikkan status
        $newStatus = !$cashier->is_active;
        
        $cashier->update([
            'is_active' => $newStatus
        ]);

        // 4. Tentukan pesan
        $pesan = $newStatus 
            ? 'Akses kasir ' . $cashier->name . ' berhasil diaktifkan kembali!' 
            : 'Akses kasir ' . $cashier->name . ' telah dinonaktifkan.';

        return back()->with('success', $pesan);
    }
}

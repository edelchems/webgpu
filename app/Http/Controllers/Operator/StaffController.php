<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\User;
use App\Models\Staff;

class StaffController extends Controller
{
    public function index(BusinessUnit $unit)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        $staffs = $unit->staff; // Pastikan relasi 'staff' sudah ada di model BusinessUnit
        $users = User::orderBy('name', 'asc')->get();

        return view('operator.staff.index', compact('unit', 'staffs', 'users'));
    }

    public function store(Request $request, BusinessUnit $unit)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        $request->validate(['user_id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->user_id);

        // Cek apakah sudah pernah terdaftar sebagai staf di unit ini
        $existingStaff = $unit->staff()->where('user_id', $user->id)->first();

        if ($existingStaff) {
            if ($existingStaff->is_active) {
                return back()->with('error', 'User ini sudah menjadi staf aktif.');
            }
            $existingStaff->update(['is_active' => true]);
            return back()->with('success', 'Staf berhasil diaktifkan kembali!');
        }

        // Simpan sebagai staf baru
        $unit->staff()->create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'is_active' => true,
        ]);

        return back()->with('success', 'Staf lapangan berhasil ditugaskan!');
    }

    public function destroy(BusinessUnit $unit, $id)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        $staff = Staff::findOrFail($id);
        $newStatus = !$staff->is_active;
        $staff->update(['is_active' => $newStatus]);

        $pesan = $newStatus ? 'Staf berhasil diaktifkan!' : 'Staf berhasil dinonaktifkan!';
        return back()->with('success', $pesan);
    }
}
<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\MaterialRequest;
use App\Models\GugusAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MaterialRequestController extends Controller
{
    // Menampilkan daftar pengajuan untuk Ketua
    public function index()
    {
        // Ambil semua pengajuan, urutkan dari yang pending dan paling baru
        $requests = MaterialRequest::with('businessUnit', 'creator')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ketua.material_requests.index', compact('requests'));
    }

    // Menampilkan detail dokumen sebelum disetujui
    public function show($id)
    {
        $materialRequest = MaterialRequest::with(['items', 'businessUnit', 'creator'])->findOrFail($id);
        return view('ketua.material_requests.show', compact('materialRequest'));
    }

    // Proses Eksekusi (Setujui / Tolak)
    public function approve(Request $request, $id)
    {
        $materialRequest = MaterialRequest::with('items', 'businessUnit')->findOrFail($id);

        // Pastikan dokumen belum diproses sebelumnya
        if ($materialRequest->status !== 'pending') {
            return back()->with('error', 'Dokumen ini sudah diproses dan tidak dapat diubah lagi.');
        }

        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_notes' => 'nullable|string|max:500'
        ]);

        $action = $request->action;
        $notes = $request->admin_notes;

        try {
            DB::transaction(function () use ($materialRequest, $action, $notes, $request) {

                $totalCost = $materialRequest->items->sum('total_price');

                if ($action === 'approve') {
                    // Ambil akun Kas Induk
                    $account = GugusAccount::first();

                    // Validasi kecukupan saldo
                    if (!$account || $account->cash_balance < $totalCost) {
                        throw new \Exception('Saldo Kas Induk tidak mencukupi untuk mendanai pengajuan senilai Rp ' . number_format($totalCost, 0, ',', '.'));
                    }

                    // 1. Potong Saldo Kas Induk (Otomatis masuk ke tabel gugus_transactions)
                    $account->addExpense(
                        $totalCost,
                        'Pencairan dana belanja REQ-' . str_pad($materialRequest->id, 5, '0', STR_PAD_LEFT) . ' untuk Unit ' . $materialRequest->businessUnit->name,
                        'material_request',
                        $materialRequest->id,
                        Auth::id()
                    );

                    // 2. Ubah status dokumen
                    $materialRequest->update([
                        'status' => 'approved',
                        'notes' => $notes // Menyimpan pesan/catatan
                    ]);

                    $materialRequest->businessUnit->increment('debt_balance', $totalCost);

                    // 3. Catat di Log File (Audit Trail)
                    Log::channel('finance')->info('PENCAIRAN_DANA_BELANJA', [
                        'dokumen' => 'REQ-' . $materialRequest->id,
                        'ketua_id' => Auth::id(),
                        'nama_ketua' => Auth::user()->name,
                        'nominal_cair' => $totalCost,
                        'unit_usaha' => $materialRequest->businessUnit->name,
                        'ip_address' => $request->ip()
                    ]);
                } elseif ($action === 'reject') {

                    // Jika ditolak, cukup ubah status dan beri catatan (tanpa memotong saldo)
                    $materialRequest->update([
                        'status' => 'rejected',
                        'notes' => $notes
                    ]);

                    Log::channel('finance')->warning('PENOLAKAN_DOKUMEN_BELANJA', [
                        'dokumen' => 'REQ-' . $materialRequest->id,
                        'ketua_id' => Auth::id(),
                        'nama_ketua' => Auth::user()->name,
                        'alasan' => $notes,
                        'ip_address' => $request->ip()
                    ]);
                }
            });

            $message = $action === 'approve'
                ? 'Dokumen disetujui. Dana sebesar Rp ' . number_format($materialRequest->items->sum('total_price'), 0, ',', '.') . ' telah dipotong dari Kas Induk.'
                : 'Dokumen pengajuan berhasil ditolak.';

            return redirect()->route('ketua.material-requests.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

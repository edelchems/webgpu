<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\GugusAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class GugusFinanceController extends Controller
{
    // Menampilkan Dashboard Kas Induk
    public function index()
    {
        // Ambil akun utama Gugus, jika belum ada otomatis buatkan dengan saldo 0
        $account = GugusAccount::firstOrCreate(
            ['id' => 1],
            ['name' => 'Kas Induk Gugus Pengelola Usaha FTK', 'balance' => 0]
        );

        // Ambil riwayat log transaksi (Buku Kas)
        $transactions = $account->transactions()->with('updater')->orderBy('created_at', 'desc')->get();

        return view('ketua.gugus_finance.index', compact('account', 'transactions'));
    }

    // Menambah Saldo (Contoh: Dana dari Rektorat / Sponsor)
    public function addFunds(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'description' => 'required|string|max:255',
        ]);

        $account = GugusAccount::findOrFail(1);

        // Memanfaatkan fungsi addIncome yang sudah kita buat sebelumnya
        $account->addIncome(
            $request->amount,
            'Penerimaan Kas: ' . $request->description,
            'manual_addition',
            null,
            Auth::id()
        );

        Log::channel('finance')->info('PENAMBAHAN_DANA_INDUK', [
            'eksekutor_id' => Auth::id(),
            'nama_eksekutor' => Auth::user()->name ?? 'Unknown',
            'nominal' => $request->amount,
            'keterangan' => $request->description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return back()->with('success', 'Dana berhasil ditambahkan ke Kas Induk.');
    }

    // Mengedit/Mengkoreksi Saldo (Mencatat Log Koreksi)
    public function adjustBalance(Request $request)
    {
        $request->validate([
            'actual_balance' => 'required|integer|min:0',
            'reason' => 'required|string|max:255',
        ]);

        $account = GugusAccount::findOrFail(1);
        $currentBalance = $account->balance;
        $newBalance = $request->actual_balance;

        if ($currentBalance === $newBalance) {
            return back()->with('error', 'Nominal saldo sama, tidak ada penyesuaian yang dilakukan.');
        }

        // Hitung selisihnya
        $difference = abs($newBalance - $currentBalance);

        // Lakukan penyesuaian berdasarkan selisih (Naik atau Turun)
        if ($newBalance > $currentBalance) {
            $account->addIncome($difference, 'Koreksi Naik (Audit): ' . $request->reason, 'balance_adjustment', null, Auth::id());
        } else {
            $account->addExpense($difference, 'Koreksi Turun (Audit): ' . $request->reason, 'balance_adjustment', null, Auth::id());
        }

        Log::channel('finance')->warning('KOREKSI_SALDO_PAKSA', [
            'eksekutor_id' => Auth::id(),
            'nama_eksekutor' => Auth::user()->name ?? 'Unknown',
            'saldo_sebelumnya' => $currentBalance,
            'saldo_baru' => $newBalance,
            'selisih' => $difference,
            'alasan_koreksi' => $request->reason,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Saldo berhasil dikoreksi dan log penyesuaian telah dicatat.');
    }
}

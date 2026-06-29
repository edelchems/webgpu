<?php

namespace App\Http\Controllers\Ketua;

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;

class UnitFinanceController extends Controller
{
    public function index()
    {
        // Mengambil semua unit usaha.
        // Asumsi: BusinessUnit memiliki atribut/kolom untuk saldo kas, misalnya 'cash_balance' atau 'balance'
        $units = BusinessUnit::all();

        return view('ketua.unit-finance.index', compact('units'));
    }

    public function show(Request $request, $id)
    {
        $unit = BusinessUnit::findOrFail($id);

        // 1. Ambil data filter bulan & tahun dari request (default kosong atau tahun ini)
        $month = $request->get('month');
        $year = $request->get('year', now()->year);

        // 2. Buat Query dasar dari relasi transaksi unit usaha
        // (Ganti 'transactions' dengan nama relasi asli di model BusinessUnit Anda)
        $query = $unit->transactions();

        // 3. Terapkan Filter Kondisional jika kasir/ketua memilih bulan & tahun
        if ($month) {
            $query->whereMonth('created_at', $month);
        }
        if ($year) {
            $query->whereYear('created_at', $year);
        }

        // 4. Jalankan Pagination + withQueryString() agar filter tidak hilang saat ganti halaman
        $transactions = $query->latest()->paginate(50)->withQueryString();

        // 5. Siapkan daftar opsi tahun untuk dropdown (contoh: tahun ini mundur ke 5 tahun lalu)
        $yearOptions = range(now()->year, now()->year - 4);

        return view('ketua.unit-finance.show', compact('unit', 'transactions', 'month', 'year', 'yearOptions'));
    }
}

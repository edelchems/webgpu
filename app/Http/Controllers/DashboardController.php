<?php

namespace App\Http\Controllers; // <--- PERBAIKAN: Menambahkan \Admin

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * 1. DASHBOARD ADMIN (Bisa lihat semua metrik & keuangan)
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard();
            case 'operator':
                return $this->operatorDashboard($request);
            case 'kasir':
                return $this->kasirDashboard();
            case 'staff':
                return $this->staffDashboard();
            default:
                // Default fallback untuk public atau role tidak dikenal
                return redirect()->route('home');
        }
    }

    private function adminDashboard()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $pendapatanHariIni = Order::whereDate('created_at', $today)->where('status', 'Selesai')->sum('grand_total');
        $pendapatanBulanIni = Order::where('created_at', '>=', $thisMonth)->where('status', 'Selesai')->sum('grand_total');
        $pesananHariIni = Order::whereDate('created_at', $today)->where('status', 'Selesai')->count();
        $totalPelanggan = User::where('role', 'customer')->count();

        $produkTerlaris = Product::orderBy('sold_count', 'desc')->take(5)->get();
        $stokTipis = Product::where('stock', '<=', 10)->orderBy('stock', 'asc')->take(5)->get();

        return view('dashboard.admin', compact(
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'pesananHariIni',
            'totalPelanggan',
            'produkTerlaris',
            'stokTipis'
        ));
    }

    /**
     * 2. DASHBOARD KASIR (Fokus pada transaksi hariannya sendiri)
     */
    public function kasirDashboard(Request $request)
    {
        $user = auth()->user();

        // 1. Ambil data kasir yang aktif untuk user ini beserta relasi unit usahanya
        $cashierRecords = $user->cashiers()->where('is_active', 1)->with('businessUnit')->get();

        // Jika tidak ada data kasir yang aktif, tolak akses
        if ($cashierRecords->isEmpty()) {
            abort(403, 'Anda tidak terdaftar sebagai kasir aktif di unit usaha manapun.');
        }

        // 2. Ekstrak data unit usaha dari record kasir
        $units = $cashierRecords->map(function ($cashier) {
            return $cashier->businessUnit;
        });

        // 3. Tentukan Unit Aktif (Dari dropdown, atau default ke unit pertama)
        $activeUnitId = $request->get('unit_id', $units->first()->id);
        $activeUnit = $units->firstWhere('id', $activeUnitId) ?? $units->first();

        // 4. Hitung transaksi harian untuk Kasir ini di Unit Aktif
        $today = Carbon::today();

        $transaksiKasirHariIni = Order::where('cashier_id', $user->id)
            ->where('business_unit_id', $activeUnit->id)
            ->whereDate('created_at', $today)
            ->count();

        $setoranHariIni = Order::where('cashier_id', $user->id)
            ->where('business_unit_id', $activeUnit->id)
            ->whereDate('created_at', $today)
            ->where('status', 'Selesai')
            ->where(function ($query) {
                $query->where('payment_method', 'like', '%tunai%')
                    ->orWhere('payment_method', 'like', '%cash%');
            })
            ->sum('grand_total');

        return view('dashboard.kasir', compact('units', 'activeUnit', 'transaksiKasirHariIni', 'setoranHariIni'));
    }

    /**
     * 3. DASHBOARD OPERATOR/MANAJER TOKO (Fokus pada operasional & stok)
     */

    private function operatorDashboard(Request $request)
    {
        $user = auth()->user();

        // 1. Ambil semua unit usaha yang ditugaskan ke operator ini
        $units = $user->businessUnits;

        // Jika operator tidak punya unit usaha satupun, cegah error
        if ($units->isEmpty()) {
            abort(403, 'Anda belum ditugaskan ke unit usaha mana pun.');
        }

        // 2. Tentukan Unit Usaha Aktif (Dari pilihan dropdown, atau default ke unit pertama)
        $activeUnitId = $request->get('unit_id', $units->first()->id);
        $activeUnit = $units->firstWhere('id', $activeUnitId) ?? $units->first();

        // 3. Filter Metrik Berdasarkan Unit Usaha Aktif
        $pesananPending = Order::where('business_unit_id', $activeUnitId)
            ->whereIn('status', ['Pending', 'Diproses'])
            ->orderBy('created_at', 'asc')
            ->take(10)
            ->get();

        // Asumsi tabel Product memiliki kolom 'business_unit_id'
        $stokMenipis = Product::where('business_unit_id', $activeUnitId)
            ->where('stock', '<=', 15)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        $drafAktif = Order::where('business_unit_id', $activeUnitId)
            ->where('status', 'Draft')
            ->where('sales_channel', 'offline')
            ->count();

        // Kirim data unit ke view untuk membuat dropdown
        return view('dashboard.operator', compact(
            'units',
            'activeUnit',
            'pesananPending',
            'stokMenipis',
            'drafAktif'
        ));
    }

    /**
     * 4. DASHBOARD STAFF GUDANG (Hanya lihat barang masuk/keluar)
     */
    public function staffDashboard()
    {
        // Contoh: Ambil jumlah barang yang perlu diproses
        $barangPerluDikirim = Order::where('status', 'Diproses')->count();

        return view('admin.dashboard.staff', compact('barangPerluDikirim'));
    }

    /**
     * RIWAYAT TRANSAKSI KASIR
     * Menampilkan daftar pesanan yang ditangani oleh kasir ini pada unit tertentu
     */
    public function kasirTransactions(Request $request)
    {
        $user = auth()->user();
        $unitId = $request->get('unit_id');

        // Pastikan parameter unit_id tersedia
        if (!$unitId) {
            return redirect()->route('dashboard.kasir')->with('error', 'Pilih unit usaha terlebih dahulu.');
        }

        // Validasi: Pastikan user ini memang kasir di unit tersebut
        $isCashierHere = $user->cashiers()->where('business_unit_id', $unitId)->where('is_active', 1)->exists();
        if (!$isCashierHere) {
            abort(403, 'Akses ditolak.');
        }

        $today = Carbon::today();

        // Tarik data pesanan yang dilayani kasir ini HARI INI
        // (Bisa dihapus whereDate-nya jika ingin menampilkan seluruh riwayat sepanjang masa)
        $transactions = Order::where('cashier_id', $user->id)
            ->where('business_unit_id', $unitId)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.kasir_transactions', compact('transactions'));
    }
}

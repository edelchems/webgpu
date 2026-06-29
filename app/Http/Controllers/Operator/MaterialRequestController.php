<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\MaterialRequest;
use App\Models\BusinessUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\MasterMaterial;

class MaterialRequestController extends Controller
{
    // 1. Menampilkan Riwayat Pengajuan
    public function index(BusinessUnit $unit)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        // Mengambil data pengajuan beserta itemnya untuk dihitung totalnya
        $requests = MaterialRequest::with(['businessUnit', 'items'])
            ->where('created_by', Auth::id())
            ->where('business_unit_id', $unit->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('operator.material_requests.index', compact('requests', 'unit'));
    }

    // 2. Menampilkan Form Tambah
    public function create(BusinessUnit $unit)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        return view('operator.material_requests.create', compact('unit'));
    }

    // FUNGSI BARU UNTUK AJAX SEARCH
    public function searchMasterMaterial(Request $request)
    {
        $keyword = $request->get('q');

        // Jika pencarian kosong atau kurang dari 2 huruf, kembalikan array kosong
        if (empty($keyword) || strlen($keyword) < 2) {
            return response()->json([]);
        }

        // Cari barang dengan batasan maksimal 15 data agar query ringan
        $materials = MasterMaterial::where('item_name', 'like', '%' . $keyword . '%')
            ->orderBy('item_name', 'asc')
            ->limit(15)
            ->get();

        return response()->json($materials);
    }

    // 3. Menyimpan Data Induk dan Detail (Master-Detail)
    public function store(Request $request)
    {
        // Validasi input berupa array
        $request->validate([
            'business_unit_id' => 'required|integer',
            'items' => 'required|array|min:1', // Wajib ada minimal 1 barang
            'items.*.item_name' => 'required|string|max:255',
            'items.*.specification' => 'nullable|string',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
            'items.*.unit_price' => 'required|integer|min:0',
            'items.*.reference_link' => 'nullable|url',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // A. Simpan Data Induk (Header)
                $materialRequest = MaterialRequest::create([
                    'business_unit_id' => $request->business_unit_id,
                    'status' => 'pending',
                    'created_by' => Auth::id(),
                ]);

                // B. Simpan Data Barang (Items)
                foreach ($request->items as $item) {
                    $totalPrice = $item['qty'] * $item['unit_price'];

                    $materialRequest->items()->create([
                        'item_name' => $item['item_name'],
                        'specification' => $item['specification'],
                        'qty' => $item['qty'],
                        'unit' => $item['unit'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $totalPrice,
                        'reference_link' => $item['reference_link'] ?? null,
                    ]);
                }
            });

            return redirect()->route('operator.material-requests.index')
                ->with('success', 'Pengajuan belanja bahan berhasil dikirim!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    // 4. Menampilkan Detail 1 Pengajuan
    public function show($id)
    {
        $materialRequest = MaterialRequest::with(['businessUnit', 'items'])
            ->where('id', $id)
            ->where('created_by', Auth::id()) // Keamanan: Hanya bisa lihat milik sendiri
            ->firstOrFail();

        return view('operator.material_requests.show', compact('materialRequest'));
    }

    public function storeMasterMaterialAjax(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'specification' => 'nullable|string',
            'unit_price' => 'nullable|integer|min:0',
            'unit' => 'required|string|max:50',
            'reference_link' => 'nullable|url', // Tambahkan validasi URL
        ]);

        try {
            $master = MasterMaterial::firstOrCreate(
                ['item_name' => trim($request->item_name)],
                [
                    'specification' => $request->specification,
                    'unit_price' => $request->unit_price ?? 0,
                    'unit' => $request->unit,
                    'reference_link' => $request->reference_link // Simpan link ke database
                ]
            );

            return response()->json([
                'success' => true,
                'data' => $master,
                'message' => 'Barang berhasil didaftarkan ke sistem.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
}

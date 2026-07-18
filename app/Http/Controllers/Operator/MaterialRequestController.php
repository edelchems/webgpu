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
                    'status' => 'draft',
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
    public function show($unit, $id)
    {
        $materialRequest = MaterialRequest::with(['businessUnit', 'items'])
            ->where('id', $id)
            ->firstOrFail();

        return view('operator.material_requests.show', compact('materialRequest'));
    }

    // 5. Mengembalikan status ke DRAFT
    public function setToDraft(Request $request, $unit, $material_request)
    {
        $materialRequest = MaterialRequest::where('id', $material_request)
            ->where('business_unit_id', $unit)
            ->firstOrFail();


        // Proteksi: Hanya status 'pending' yang bisa diubah
        if ($materialRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus "Menunggu Persetujuan" yang dapat diubah kembali ke draf.');
        }

        $materialRequest->update(['status' => 'draft']);

        // Redirect ke halaman edit agar operator bisa langsung memperbaiki
        return redirect()->route('operator.material-requests.edit', ['unit' => $unit, 'material_request' => $material_request])
            ->with('success', 'Pengajuan telah dikembalikan ke draf. Silakan lakukan perubahan yang diperlukan.');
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

    public function edit($unit, $material_request)
    {
        // 1. Ambil data material request beserta items dan business unit-nya
        $materialRequest = MaterialRequest::with(['items', 'businessUnit'])
            ->where('id', $material_request)
            ->where('business_unit_id', $unit)
            ->firstOrFail();


        // 3. Proteksi: Hanya status 'draft' yang bisa diupdate
        if ($materialRequest->status !== 'draft') {
            return redirect()->route('operator.material-requests.index', ['unit' => $unit])
                ->with('error', 'Hanya pengajuan berstatus "Draf" yang dapat diubah.');
        }

        // 4. Siapkan data items. 
        // Menggunakan old('items') agar jika ada error validasi saat submit, data yang diketik tidak hilang.
        $formattedItems = old('items', $materialRequest->items->map(function ($item) {
            return [
                'item_name' => $item->item_name,
                'specification' => $item->specification,
                'qty' => (int) $item->qty,
                'unit' => $item->unit,
                'unit_price' => (int) $item->unit_price,
                'reference_link' => $item->reference_link ?? '',
            ];
        })->toArray());

        // Sesuaikan 'operator.material-requests.edit' dengan lokasi path view blade Anda
        return view('operator.material_requests.edit', compact('materialRequest', 'formattedItems'));
    }

    public function update(Request $request, $unit, $material_request)
    {
        $materialRequest = MaterialRequest::where('id', $material_request)
            ->where('business_unit_id', $unit)
            ->firstOrFail();

        // Proteksi: Hanya pembuatnya yang bisa mengubah
        //abort_unless($materialRequest->created_by === Auth::id(), 403, 'Anda tidak memiliki izin untuk mengubah pengajuan ini.');

        // Proteksi: Hanya status 'draft' yang bisa diupdate
        if ($materialRequest->status !== 'draft') {
            return redirect()->route('operator.material-requests.index', ['unit' => $unit])
                ->with('error', 'Hanya pengajuan berstatus "Draf" yang dapat diubah.');
        }

        // Validasi input
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.specification' => 'nullable|string',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
            'items.*.unit_price' => 'required|integer|min:0',
            'items.*.reference_link' => 'nullable|url',
        ]);

        try {
            DB::transaction(function () use ($request, $materialRequest) {
                // 1. Hapus semua item lama yang terkait dengan pengajuan ini
                $materialRequest->items()->delete();

                // 2. Masukkan kembali item yang baru dari form
                foreach ($request->items as $item) {
                    $totalPrice = $item['qty'] * $item['unit_price'];
                    $materialRequest->items()->create(array_merge($item, ['total_price' => $totalPrice]));
                }

                // 3. Update status pengajuan kembali ke 'pending'
                $materialRequest->update(['status' => 'draft']);
            });

            // Perbaikan parameter URL route: pastikan memanggil parameter route yang sesuai (biasanya material_request)
            return redirect()->route('operator.material-requests.show', [
                'unit' => $unit,
                'material_request' => $materialRequest->id
            ])->with('success', 'Pengajuan berhasil diperbarui dan dikirim ulang untuk persetujuan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat memperbarui: ' . $e->getMessage());
        }
    }

    public function submit(Request $request, $unit, $id)
    {
        // 1. Ambil data pengajuan
        $materialRequest = MaterialRequest::with('items')
            ->where('id', $id)
            ->where('business_unit_id', $unit)
            ->firstOrFail();

        // 2. Proteksi Akses: Hanya pembuatnya yang bisa mengajukan
        abort_unless($materialRequest->created_by === Auth::id(), 403, 'Anda tidak memiliki izin.');

        // 3. Validasi Status: Pastikan statusnya masih draft
        if ($materialRequest->status !== 'draft') {
            return back()->with('error', 'Hanya pengajuan draf yang dapat diajukan.');
        }

        // 4. Validasi Item: Cegah user mengajukan form yang kosong (tanpa barang)
        if ($materialRequest->items->count() === 0) {
            return back()->with('error', 'Tidak bisa mengajukan pengajuan kosong. Silakan tambahkan item barang terlebih dahulu melalui tombol Edit.');
        }

        // 5. Update status menjadi pending
        $materialRequest->update([
            'status' => 'pending'
        ]);

        // 6. Redirect kembali ke halaman show dengan pesan sukses
        return back()->with('success', 'Berhasil! Pengajuan belanja bahan telah dikirim dan menunggu persetujuan Ketua Gugus.');
    }
}

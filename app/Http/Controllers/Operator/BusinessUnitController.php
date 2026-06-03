<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Cart;

class BusinessUnitController extends Controller
{
    //
    public function index()
    {
        // 1. Mengambil unit usaha yang ditugaskan ke operator
        $units = auth()->user()->businessUnits()
            ->withCount('operators') // Tetap tampilkan jumlah tim
            ->latest()
            ->get();

        // 2. Menghitung notifikasi untuk SETIAP unit usaha
        foreach ($units as $unit) {

            // A. Hitung permintaan harga (Quotations) yang belum dikonfirmasi
            $unit->pendingQuotations = \App\Models\Cart::where('is_confirmed', false)
                ->whereHas('product', function ($q) use ($unit) {
                    $q->where('business_unit_id', $unit->id);
                })->count();

            // B. FITUR BARU: Hitung pesanan masuk (Orders) yang sudah lunas (Dikemas)
            $unit->pendingOrders = \App\Models\Order::where('status', 'Dikemas')
                ->whereHas('items.product', function ($q) use ($unit) {
                    $q->where('business_unit_id', $unit->id);
                })->count();
        }

        // 3. Kirim data ke view
        return view('operator.business_units.index', compact('units'));
    }

    // ... fungsi editWebsite tetap sama (pastikan me-load relasi banner)
    public function editWebsite($id)
    {
        $unit = auth()->user()->businessUnits()->with('banners')->findOrFail($id);
        return view('operator.business_units.website', compact('unit'));
    }

    public function updateWebsite(Request $request, $id)
    {
        $unit = auth()->user()->businessUnits()->findOrFail($id);

        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'youtube_url' => 'nullable|url'
        ]);

        if ($request->hasFile('logo')) {
            if ($unit->logo_path) {
                \Storage::disk('public')->delete($unit->logo_path);
            }
            $unit->logo_path = $request->file('logo')->store('logos', 'public');
        }

        // 2. Proses Rakit FAQ (Tetap sama seperti sebelumnya)
        $faqs = [];
        if ($request->has('faq_questions')) {
            foreach ($request->faq_questions as $index => $question) {
                if (!empty($question) && !empty($request->faq_answers[$index])) {
                    $faqs[] = ['question' => $question, 'answer' => $request->faq_answers[$index]];
                }
            }
        }

        // 3. Simpan Data Teks
        $unit->about_text = $request->about_text;
        $unit->youtube_url = $request->youtube_url;
        $unit->faqs = empty($faqs) ? null : $faqs;
        $unit->save();

        return back()->with('success', 'Pengaturan website publik berhasil diperbarui!');
    }

    // Fungsi Baru: Untuk menghapus satu gambar slider tertentu
    public function destroyBanner($id)
    {
        $banner = \App\Models\BusinessUnitBanner::findOrFail($id);

        // Validasi kepemilikan
        $isOwner = auth()->user()->businessUnits()
            ->where('business_units.id', $banner->business_unit_id)
            ->exists();

        if ($isOwner) {
            // Hapus file fisik dan record database
            \Storage::disk('public')->delete($banner->image_path);
            $banner->delete();

            return response()->json([
                'success' => true,
                'message' => 'Banner berhasil dihapus'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Anda tidak memiliki akses.'
        ], 403);
    }

    public function uploadBannerAJAX(Request $request, $id)
    {
        $unit = auth()->user()->businessUnits()->findOrFail($id);

        $request->validate([
            'banners.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:20048',
        ]);

        $uploadedBanners = [];

        if ($request->hasFile('banners')) {
            foreach ($request->file('banners') as $image) {
                // Simpan gambar ke storage
                $path = $image->store('banners', 'public');
                // Simpan ke database
                $banner = $unit->banners()->create(['image_path' => $path]);

                // Siapkan data untuk dikirim kembali ke tampilan (Frontend)
                $uploadedBanners[] = [
                    'id' => $banner->id,
                    'url' => asset('storage/' . $path)
                ];
            }
        }

        // Kembalikan respons dalam bentuk JSON
        return response()->json([
            'success' => true,
            'banners' => $uploadedBanners,
            'message' => 'Banner berhasil diunggah'
        ]);
    }

    // 1. Menampilkan Halaman Daftar Permintaan
    public function quotationIndex(BusinessUnit $unit)
    {
        // Pengecekan Akses: Pastikan operator yang login tergabung dalam unit usaha ini
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403, 'Anda tidak memiliki akses ke Unit Usaha ini.');

        // Ambil data keranjang yang belum dikonfirmasi khusus untuk unit usaha ini
        $pendingQuotations = Cart::where('is_confirmed', false)
            ->whereHas('product', function ($q) use ($unit) {
                $q->where('business_unit_id', $unit->id);
            })
            ->with(['user', 'product', 'variation']) // Ambil relasi agar tidak lambat (N+1 issue)
            ->latest()
            ->get();

        return view('operator.business_units.quotations', compact('unit', 'pendingQuotations'));
    }

    // 2. Memproses Harga Fix yang Diinput Operator
    public function quotationConfirm(Request $request, BusinessUnit $unit, \App\Models\Cart $cart)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        // 1. Tentukan batas harga berdasarkan apakah ini variasi atau produk tunggal
        $minPrice = $cart->variation ? $cart->variation->min_price : $cart->product->min_price;
        $maxPrice = $cart->variation ? $cart->variation->max_price : $cart->product->max_price;

        // 2. Validasi input
        $request->validate([
            'fixed_price' => [
                'required',
                'numeric',
                'min:' . $minPrice,
                'max:' . $maxPrice,
            ]
        ], [
            'fixed_price.min' => 'Harga tidak boleh lebih kecil dari batas minimum (Rp ' . number_format($minPrice, 0, ',', '.') . ')',
            'fixed_price.max' => 'Harga tidak boleh lebih besar dari batas maksimum (Rp ' . number_format($maxPrice, 0, ',', '.') . ')',
        ]);

        $productData = $cart->product_data;
        $productData['price'] = $request->fixed_price;

        $cart->update([
            'product_data' => $productData,
            'is_confirmed' => true,
        ]);

        return back()->with('success', 'Harga berhasil dikonfirmasi sesuai rentang!');
    }
}

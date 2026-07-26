<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\BusinessUnit;
use App\Models\Category;
use App\Models\BusinessField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductImage;

class UnitProductController extends Controller
{
    /**
     * FUNGSI KEAMANAN (AUTHORIZATION)
     * Memastikan operator benar-benar memiliki akses ke unit usaha tersebut.
     */
    private function checkAccess(BusinessUnit $unit)
    {
        // Mengecek relasi many-to-many melalui tabel pivot business_unit_user
        $hasAccess = $unit->operators()->where('user_id', auth()->id())->exists();

        abort_unless($hasAccess, 403, 'Akses Ditolak! Anda tidak ditugaskan di Gugus Pengelola Usaha ini.');
    }

    // ====================================================================

    /**
     * Tampilkan Daftar Produk Unit Tertentu
     */
    public function index(BusinessUnit $unit)
    {
        $this->checkAccess($unit);

        $products = Product::where('business_unit_id', $unit->id)
            ->with(['category', 'businessField', 'variations'])
            ->latest()
            ->get();

        return view('operator.products.index', compact('unit', 'products'));
    }

    /**
     * Form Tambah Produk
     */
    public function create(BusinessUnit $unit)
    {
        $this->checkAccess($unit);

        $categories = Category::orderBy('name', 'asc')->get();
        $fields = BusinessField::orderBy('name', 'asc')->get();

        return view('operator.products.create', compact('unit', 'categories', 'fields'));
    }

    /**
     * Simpan Produk Baru (Induk & Variasi)
     */
    public function store(Request $request, BusinessUnit $unit)
    {
        $this->checkAccess($unit);

        // 1. Validasi Input Dasar
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'business_field_id' => 'required|exists:business_fields,id',
            'description' => 'nullable|string',
            'status' => 'required|in:Tersedia,Habis,Coming Soon,Draft',

            // Validasi Multi-Image
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',

            // Validasi Pre-order
            'is_preorder' => 'required|boolean',

            // Validasi Logistik & Pengambilan
            'can_be_ordered_online' => 'required|in:0,1,2',
            'limited_area_description' => 'nullable|string|max:255',
            'delivery_method' => 'required|in:shipping,pickup',
            'pickup_time_info' => 'nullable|string|max:255',
            'pickup_location' => 'nullable|string|max:255',

            // Validasi Jasa & Reservasi
            'is_service' => 'nullable|boolean',
            'duration_minutes' => 'nullable|required_if:need_reservation,1|integer|min:5',
            'reward_points' => 'nullable|numeric|min:0',
            'need_reservation' => 'nullable|boolean',
        ]);

        $hasVariations = $request->boolean('has_variations');

        // Variabel penampung untuk harga dan stok utama produk
        $basePrice = 0;
        $totalStock = 0;
        $isProductPriceRange = false;
        $productMinPrice = null;
        $productMaxPrice = null;

        // 2. Validasi Lanjutan Berdasarkan Mode (Variasi vs Tunggal)
        if ($hasVariations) {
            $request->validate([
                'variations' => 'required|array|min:1',
                'variations.*.name' => 'required|string|max:255',
                'variations.*.stock' => 'required|integer|min:0',
                'variations.*.image' => 'nullable|image|max:2048',
                // Harga divalidasi fleksibel karena bisa harga tetap atau rentang
                'variations.*.price' => 'nullable|numeric|min:0',
                'variations.*.min_price' => 'nullable|numeric|min:0',
                'variations.*.max_price' => 'nullable|numeric|min:0',

                // TAMBAHAN: Validasi poin insentif untuk setiap variasi
                'variations.*.reward_points' => 'nullable|integer|min:0',
            ]);

            $totalStock = collect($request->variations)->sum('stock');

            // Harga dasar untuk etalase diambil dari varian paling murah (baik harga tetap maupun min_price)
            $basePrice = collect($request->variations)->map(function ($var) {
                return !empty($var['is_price_range']) ? (float)$var['min_price'] : (float)$var['price'];
            })->min() ?? 0;
        } else {
            // Logika untuk Produk Tunggal
            $isProductPriceRange = $request->boolean('is_price_range');

            if ($isProductPriceRange) {
                $request->validate([
                    'min_price' => 'required|numeric|min:0',
                    'max_price' => 'required|numeric|gte:min_price', // Max harus >= Min
                    'stock' => 'required|integer|min:0',

                    // TAMBAHAN: Validasi poin insentif untuk produk tunggal (rentang harga)
                    'reward_points' => 'nullable|integer|min:0',
                ]);
                $basePrice = 0; // Karena rentang harga, harga utama 0
                $productMinPrice = $request->min_price;
                $productMaxPrice = $request->max_price;
            } else {
                $request->validate([
                    'price' => 'required|numeric|min:0',
                    'stock' => 'required|integer|min:0',

                    // TAMBAHAN: Validasi poin insentif untuk produk tunggal (harga tetap)
                    'reward_points' => 'nullable|integer|min:0',
                ]);
                $basePrice = $request->price;
            }
            $totalStock = $request->stock;
        }

        // Validasi Detail Pre-Order
        if ($request->is_preorder) {
            $request->validate([
                'preorder_type' => 'required|in:days,date',
                'preorder_days' => 'required_if:preorder_type,days|integer|min:1|nullable',
                'preorder_date' => 'required_if:preorder_type,date|date|nullable',
            ]);
        }

        // 3. Eksekusi Penyimpanan dengan Database Transaction
        DB::beginTransaction();

        try {
            // Pembersihan Data Pre-Order
            $preorderType = null;
            $preorderDays = null;
            $preorderDate = null;

            if ($request->is_preorder) {
                $preorderType = $request->preorder_type;
                if ($preorderType === 'days') {
                    $preorderDays = $request->preorder_days;
                } elseif ($preorderType === 'date') {
                    $preorderDate = $request->preorder_date;
                }
            }

            // Pembersihan Data Reservasi & Jasa
            $isService = $request->boolean('is_service');


            // B. Simpan Produk Utama
            $product = Product::create([
                'business_unit_id' => $unit->id,
                'category_id' => $request->category_id,
                'business_field_id' => $request->business_field_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . Str::random(6),

                // Harga dan Rentang Harga Utama
                'price' => $basePrice,
                'is_price_range' => $isProductPriceRange,
                'min_price' => $productMinPrice,
                'max_price' => $productMaxPrice,
                'stock' => $totalStock,

                'description' => $request->description,
                'status' => $request->status,
                'can_be_ordered_online' => $request->can_be_ordered_online,
                'limited_area_description' => $request->input('limited_area_description', null),

                'is_preorder' => $request->is_preorder,
                'preorder_type' => $preorderType,
                'preorder_days' => $preorderDays,
                'preorder_date' => $preorderDate,

                'delivery_method' => $request->input('delivery_method', 'shipping'),
                'pickup_time_info' => $request->input('pickup_time_info', null),
                'pickup_location' => $request->input('pickup_location', null),

                'is_service' => $isService,
                'need_reservation' => $request->boolean('need_reservation'),
                'duration_minutes' => $request->duration_minutes,
                'reward_points' => $request->reward_points ?? 0,
            ]);

            // C. Simpan Multi-Gambar
            $uploadedPaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    if ($image) {
                        $path = $image->store('products', 'public');
                        $uploadedPaths[] = $path;

                        $product->images()->create([
                            'image_path' => $path,
                            'is_primary' => $index == 0 ? true : false,
                            'sort_order' => $index,
                        ]);
                    }
                }
            }

            // D. Simpan Variasi (Jika Ada)
            if ($hasVariations && $request->has('variations')) {
                foreach ($request->variations as $index => $varData) {
                    $varImagePath = null;
                    if ($request->hasFile("variations.{$index}.image")) {
                        $varImagePath = $request->file("variations.{$index}.image")->store('products/variations', 'public');
                        $uploadedPaths[] = $varImagePath;
                    }

                    // Deteksi apakah variasi ini menggunakan rentang harga
                    $isVarRange = !empty($varData['is_price_range']);

                    $product->variations()->create([
                        'name' => $varData['name'],
                        'stock' => $varData['stock'],
                        'image_path' => $varImagePath,

                        // Kolom Rentang Harga Khusus Variasi
                        'is_price_range' => $isVarRange,
                        'price' => $isVarRange ? 0 : $varData['price'],
                        'min_price' => $isVarRange ? $varData['min_price'] : null,
                        'max_price' => $isVarRange ? $varData['max_price'] : null,
                        'reward_points' => $varData['reward_points'] ?? 0,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('operator.units.products.index', $unit->id)
                ->with('success', 'Produk berhasil dipublikasikan di ' . $unit->name);
        } catch (\Exception $e) {
            DB::rollBack();

            if (!empty($uploadedPaths)) {
                foreach ($uploadedPaths as $path) {
                    Storage::disk('public')->delete($path);
                }
            }

            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan: ' . $e->getMessage()]);
        }
    }

    /**
     * Update Status Cepat (AJAX)
     */
    public function updateStatus(Request $request, BusinessUnit $unit, Product $product)
    {
        $this->checkAccess($unit);

        if ($product->business_unit_id !== $unit->id) {
            return response()->json(['success' => false], 403);
        }

        $request->validate([
            'status' => 'required|in:Tersedia,Habis,Coming Soon,Pre-Order,Draft'
        ]);

        $product->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    /**
     * 5. HALAMAN KELOLA VARIASI (EDIT VARIAN)
     */
    public function variations(BusinessUnit $unit, Product $product)
    {
        $this->checkAccess($unit);

        // Pastikan produk milik unit ini
        abort_unless($product->business_unit_id === $unit->id, 403, 'Produk tidak ditemukan di unit ini.');

        // Muat produk beserta variasinya
        $product->load('variations');

        return view('operator.products.variations', compact('unit', 'product'));
    }

    /**
     * 6. PROSES SIMPAN PERUBAHAN VARIASI (UPDATE)
     */
    public function updateVariations(Request $request, BusinessUnit $unit, Product $product)
    {
        $this->checkAccess($unit);
        abort_unless($product->business_unit_id === $unit->id, 403);

        // 1. Validasi Diperbarui untuk mendukung Rentang Harga & Poin Staf
        $request->validate([
            'variations' => 'required|array|min:1',
            'variations.*.name' => 'required|string|max:255',
            'variations.*.stock' => 'required|integer|min:0',
            'variations.*.image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            // Harga dibuat nullable/fleksibel karena tergantung status is_price_range
            'variations.*.price' => 'nullable|numeric|min:0',
            'variations.*.min_price' => 'nullable|numeric|min:0',
            'variations.*.max_price' => 'nullable|numeric|min:0',

            // TAMBAHAN: Validasi poin hadiah staf
            'variations.*.reward_points' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $existingVarIds = $product->variations()->pluck('id')->toArray();
            $keptVarIds = [];

            foreach ($request->variations as $index => $varData) {
                $varImagePath = null;

                // Jika ada file foto yang diunggah
                if ($request->hasFile("variations.{$index}.image")) {
                    $varImagePath = $request->file("variations.{$index}.image")->store('products/variations', 'public');
                }

                // Logika Penentuan Harga (Rentang vs Tetap)
                $isVarRange = !empty($varData['is_price_range']);
                $varPrice = $isVarRange ? 0 : ($varData['price'] ?? 0);
                $varMinPrice = $isVarRange ? ($varData['min_price'] ?? 0) : null;
                $varMaxPrice = $isVarRange ? ($varData['max_price'] ?? 0) : null;

                // Ambil nilai poin insentif, default 0 jika kosong
                $rewardPoints = $varData['reward_points'] ?? 0;

                if (isset($varData['id']) && in_array($varData['id'], $existingVarIds)) {
                    // 2. UPDATE VARIASI LAMA
                    $variation = $product->variations()->find($varData['id']);

                    // Jika ada gambar baru, hapus gambar lama dari storage
                    if ($varImagePath && $variation->image_path) {
                        Storage::disk('public')->delete($variation->image_path);
                    }

                    $variation->update([
                        'name' => $varData['name'],
                        'stock' => $varData['stock'],
                        'is_price_range' => $isVarRange,
                        'price' => $varPrice,
                        'min_price' => $varMinPrice,
                        'max_price' => $varMaxPrice,
                        'reward_points' => $rewardPoints, // <-- Simpan perubahan poin
                        'image_path' => $varImagePath ?? $variation->image_path
                    ]);

                    $keptVarIds[] = $variation->id;
                } else {
                    // 3. TAMBAH VARIASI BARU
                    $newVar = $product->variations()->create([
                        'name' => $varData['name'],
                        'stock' => $varData['stock'],
                        'is_price_range' => $isVarRange,
                        'price' => $varPrice,
                        'min_price' => $varMinPrice,
                        'max_price' => $varMaxPrice,
                        'reward_points' => $rewardPoints, // <-- Simpan poin untuk variasi baru
                        'image_path' => $varImagePath
                    ]);
                    $keptVarIds[] = $newVar->id;
                }
            }

            // 4. HAPUS VARIASI (Yang ada di DB tapi dihapus dari form UI)
            $toDeleteIds = array_diff($existingVarIds, $keptVarIds);
            if (!empty($toDeleteIds)) {
                $varsToDelete = $product->variations()->whereIn('id', $toDeleteIds)->get();
                foreach ($varsToDelete as $vDel) {
                    if ($vDel->image_path) Storage::disk('public')->delete($vDel->image_path);
                    $vDel->delete();
                }
            }

            // 5. KALKULASI ULANG HARGA & STOK PRODUK INDUK
            // Mengambil semua data variasi terbaru setelah di-update/ditambah/dihapus
            $freshVariations = $product->variations()->get();

            // Mencari harga dasar paling murah di antara semua variasi
            $basePrice = $freshVariations->map(function ($v) {
                return $v->is_price_range ? (float)$v->min_price : (float)$v->price;
            })->min() ?? 0;

            $product->update([
                'price' => $basePrice,
                'stock' => $freshVariations->sum('stock') ?? 0
            ]);

            DB::commit();

            return redirect()->route('operator.units.products.index', $unit->id)
                ->with('success', 'Varian produk ' . $product->name . ' berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal memperbarui variasi: ' . $e->getMessage()]);
        }
    }

    /**
     * 7. HALAMAN EDIT PRODUK UTAMA
     */
    public function edit(BusinessUnit $unit, Product $product)
    {
        $this->checkAccess($unit);
        abort_unless($product->business_unit_id === $unit->id, 403, 'Produk tidak ditemukan di unit ini.');

        $categories = Category::orderBy('name', 'asc')->get();
        $fields = BusinessField::orderBy('name', 'asc')->get();

        // Cek apakah produk ini punya variasi (untuk menyembunyikan input harga/stok utama di view)
        $hasVariations = $product->variations()->exists();

        return view('operator.products.edit', compact('unit', 'product', 'categories', 'fields', 'hasVariations'));
    }

    /**
     * 8. PROSES UPDATE PRODUK UTAMA
     */
    public function update(Request $request, BusinessUnit $unit, Product $product)
    {
        $this->checkAccess($unit);
        abort_unless($product->business_unit_id === $unit->id, 403);

        $hasVariations = $product->variations()->exists();

        // 1. Definisikan Aturan Validasi Dasar
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'business_field_id' => 'required|exists:business_fields,id',
            'description' => 'nullable|string',
            'status' => 'required|in:Tersedia,Habis,Coming Soon,Draft',

            // Logistik & Jangkauan
            'can_be_ordered_online' => 'required|integer|in:0,1,2',
            'limited_area_description' => 'nullable|string|max:255',
            'delivery_method' => 'required|in:shipping,pickup',
            'pickup_time_info' => 'nullable|string|max:255',
            'pickup_location' => 'nullable|string|max:255',

            // Sistem Pre-Order
            'is_preorder' => 'required|boolean',

            // Jasa & Reservasi
            'is_service' => 'nullable|boolean',
            'need_reservation' => 'nullable|boolean',
            'duration_minutes' => 'nullable|required_if:need_reservation,1|integer|min:5',

            // Multi-Gambar
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deleted_images' => 'nullable|array',
            'reward_points' => 'nullable|numeric|min:0'
        ];

        // 2. Validasi Harga (Khusus Jika TIDAK Punya Variasi)
        $isProductPriceRange = false;

        if (!$hasVariations) {
            $isProductPriceRange = $request->boolean('is_price_range');

            if ($isProductPriceRange) {
                // Aturan untuk Rentang Harga
                $rules['min_price'] = 'required|numeric|min:0';
                $rules['max_price'] = 'required|numeric|gte:min_price'; // Max harus >= Min
                $rules['stock'] = 'required|integer|min:0';
            } else {
                // Aturan untuk Harga Tetap
                $rules['price'] = 'required|numeric|min:0';
                $rules['stock'] = 'required|integer|min:0';
            }
        }

        // Validasi Pre-Order HANYA berjalan jika Toggle PO dinyalakan
        if ($request->is_preorder) {
            $rules['preorder_type'] = 'required|in:days,date';
            $rules['preorder_days'] = 'required_if:preorder_type,days|integer|min:1|nullable';
            $rules['preorder_date'] = 'required_if:preorder_type,date|date|nullable';
        }

        // 3. Eksekusi Validasi
        $request->validate($rules);

        DB::beginTransaction();
        try {
            $isService = $request->boolean('is_service');
            $needReservation = $request->boolean('need_reservation');

            // 4. Persiapkan data dasar yang akan diupdate
            $updateData = [
                'name' => $request->name,
                'category_id' => $request->category_id,
                'business_field_id' => $request->business_field_id,
                'description' => $request->description,
                'status' => $request->status,

                'can_be_ordered_online' => $request->can_be_ordered_online,
                'limited_area_description' => $request->input('limited_area_description', null),
                'delivery_method' => $request->input('delivery_method', 'shipping'),
                'pickup_time_info' => $request->input('pickup_time_info', null),
                'pickup_location' => $request->input('pickup_location', null),

                'is_preorder' => $request->is_preorder,
                'preorder_type' => $request->input('preorder_type', null),
                'preorder_days' => $request->input('preorder_days', null),
                'preorder_date' => $request->input('preorder_date', null),

                'is_service' => $isService,
                'reward_points' => $request->reward_points ?? 0,
                'need_reservation' => $needReservation,
                'duration_minutes' => $needReservation ? $request->input('duration_minutes', null) : null,

            ];


            // MANAJEMEN DATA PRE-ORDER (Pembersihan)
            if (empty($updateData['is_preorder'])) {
                $updateData['preorder_type'] = null;
                $updateData['preorder_days'] = null;
                $updateData['preorder_date'] = null;
            } else {
                if ($updateData['preorder_type'] === 'days') {
                    $updateData['preorder_date'] = null;
                } elseif ($updateData['preorder_type'] === 'date') {
                    $updateData['preorder_days'] = null;
                }
            }

            // MANAJEMEN HARGA & STOK (Hanya untuk produk tanpa variasi)
            if (!$hasVariations) {
                $updateData['is_price_range'] = $isProductPriceRange;
                $updateData['stock'] = $request->stock;

                if ($isProductPriceRange) {
                    $updateData['price'] = 0; // Reset harga tetap jadi 0
                    $updateData['min_price'] = $request->min_price;
                    $updateData['max_price'] = $request->max_price;
                } else {
                    $updateData['price'] = $request->price;
                    $updateData['min_price'] = null; // Bersihkan rentang harga lama
                    $updateData['max_price'] = null;
                }
            }

            // Update slug jika nama berubah
            if ($product->name !== $request->name) {
                $updateData['slug'] = Str::slug($request->name) . '-' . Str::random(6);
            }

            // Eksekusi Update Text ke Database
            $product->update($updateData);

            // =========================================================
            // 5. MANAJEMEN MULTI-IMAGE (Hapus & Tambah Gambar Baru)
            // =========================================================
            if ($request->has('deleted_images')) {
                foreach ($request->deleted_images as $imageId) {
                    if ($imageId === 'legacy') {
                        if ($product->image_path) {
                            Storage::disk('public')->delete($product->image_path);
                            $product->update(['image_path' => null]);
                        }
                    } else {
                        $img = \App\Models\ProductImage::find($imageId);
                        if ($img) {
                            Storage::disk('public')->delete($img->image_path);
                            $img->delete();
                        }
                    }
                }
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    if ($image) {
                        $path = $image->store('products', 'public');

                        $product->images()->create([
                            'image_path' => $path,
                            'is_primary' => $index == 0 ? true : false,
                            'sort_order' => $index,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('operator.units.products.index', $unit->id)
                ->with('success', 'Detail Produk ' . $product->name . ' berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal memperbarui produk: ' . $e->getMessage()]);
        }
    }
}

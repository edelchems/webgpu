<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with(['product', 'variation'])->where('user_id', auth()->id())->get();
        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variation_id' => 'nullable|exists:product_variations,id',
            'quantity' => 'required|integer|min:1',
            'reservation_date' => 'nullable|date',
            'reservation_time' => 'nullable',
            // Jika Anda menggunakan kolom 'note' di keranjang, tambahkan juga
            'note' => 'nullable|string'
        ]);

        $product = Product::with(['category', 'businessUnit'])->findOrFail($request->product_id);
        $user = auth()->user();

        if ($product->status === 'Habis' || $product->status === 'Draft') {
            return response()->json(['success' => false, 'message' => 'Maaf, produk ini tidak tersedia.'], 400);
        }

        // Cek apakah produk ini jasa, jika ya, PASTIKAN tanggal diisi!
        if ($product->need_reservation && (!$request->reservation_date || !$request->reservation_time)) {
            return response()->json([
                'success' => false,
                'message' => 'Tanggal dan jam reservasi wajib diisi untuk layanan ini!'
            ]);
        }

        // Blokir jika pesanan hanya di toko TAPI BUKAN jasa (Barang fisik)
        if ($product->can_be_ordered_online == 0 && !$product->is_service) {
            return response()->json([
                'success' => false,
                'message' => 'Produk ini hanya melayani pembelian di tempat.'
            ]);
        }

        $stockAvailable = 0;
        $variation = null;
        $isPriceRange = false; // <-- FITUR BARU: Deteksi status rentang harga

        // Cek Variasi
        if ($product->variations()->count() > 0) {
            if (!$request->variation_id) {
                return response()->json(['success' => false, 'message' => 'Silakan pilih variasi produk terlebih dahulu.'], 400);
            }
            $variation = \App\Models\ProductVariation::findOrFail($request->variation_id);
            $stockAvailable = $variation->stock;
            $isPriceRange = $variation->is_price_range; // Cek harga rentang di variasi
        } else {
            $stockAvailable = $product->stock;
            $isPriceRange = $product->is_price_range; // Cek harga rentang di produk tunggal
        }

        // Cek Item di Keranjang berdasarkan tanggal & jam reservasi juga
        $cartItem = \App\Models\Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('product_variation_id', $request->variation_id)
            ->where('reservation_date', $request->reservation_date) // Harus cari yang jadwalnya sama persis
            ->where('reservation_time', $request->reservation_time) // Harus cari yang jadwalnya sama persis
            ->first();

        $requestedQty = $cartItem ? $cartItem->quantity + $request->quantity : $request->quantity;

        if ($requestedQty > $stockAvailable) {
            return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi! Sisa stok: ' . $stockAvailable], 400);
        }

        // === MEMBUAT SNAPSHOT DATA PRODUK (JSON) ===
        $productSnapshot = [
            'name' => $product->name,
            'category_name' => $product->category->name ?? 'Umum',
            'business_unit_name' => $product->businessUnit->name ?? '-',
            'variation_name' => $variation ? $variation->name : null,
            'price' => $variation ? $variation->price : $product->price,
            'image_path' => ($variation && $variation->image_path) ? $variation->image_path : $product->image_path,
        ];

        // === LOGIKA STATUS KONFIRMASI (FITUR QUOTATION) ===
        // Jika isPriceRange = true (rentang harga), maka is_confirmed = false (menunggu admin)
        // Jika isPriceRange = false (harga tetap), maka is_confirmed = true (langsung bisa bayar)
        $isConfirmed = !$isPriceRange;

        // Simpan ke Database
        if ($cartItem) {
            // Update quantity, note, dan perbarui snapshot JSON
            $cartItem->update([
                'quantity' => $requestedQty,
                'product_data' => $productSnapshot,
                'note' => $request->note ?? $cartItem->note, // Update note jika ada yg baru
                'is_confirmed' => $isConfirmed // Update status konfirmasi
            ]);
        } else {
            // Buat baris baru (Sertakan reservation_date, reservation_time, dan is_confirmed)
            \App\Models\Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'product_variation_id' => $request->variation_id,
                'quantity' => $request->quantity,
                'product_data' => $productSnapshot,
                'note' => $request->note, // Catatan order
                'reservation_date' => $request->reservation_date,
                'reservation_time' => $request->reservation_time,
                'is_confirmed' => $isConfirmed, // <--- MENYIMPAN STATUS RENTANG HARGA
            ]);
        }

        $cartCount = \App\Models\Cart::where('user_id', $user->id)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => $product->is_service ? 'Jasa/Barang berhasil ditambahkan ke keranjang!' : 'Produk berhasil ditambahkan ke keranjang!',
            'cart_count' => $cartCount
        ]);
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);

        $request->validate(['quantity' => 'required|integer|min:1']);

        $stockAvailable = $cart->variation ? $cart->variation->stock : $cart->product->stock;

        if ($request->quantity > $stockAvailable) {
            return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi']);
        }

        $cart->update(['quantity' => $request->quantity]);
        return response()->json(['success' => true]);
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);

        $cart->delete();
        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}

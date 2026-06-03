<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function show(Request $request, BusinessUnit $unit, $slug = null)
    {
        // Pastikan unit usaha aktif, jika tidak, tampilkan error 404
        abort_unless($unit->is_active, 404, 'Toko tidak ditemukan atau sedang tidak aktif.');

        // 1. Muat relasi tipe dan banner (FAQ tidak perlu dimuat karena berupa Array JSON)
        $unit->load(['type', 'banners']);

        // Tangkap parameter filter & sorting
        $sort = $request->query('sort', 'newest');
        $categoryId = $request->query('category');

        // 2. Query Produk dengan Eager Loading Multi-Image & Variasi
        $query = Product::with([
            'category',
            'variations',
            'images' => function ($q) {
                $q->orderBy('sort_order', 'asc'); // Pastikan foto sampul (index 0) dipanggil duluan
            }
        ])
            ->where('business_unit_id', $unit->id)
            ->published(); // Menggunakan scope published

        // Filter berdasarkan kategori
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Logika Pengurutan
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        // Eksekusi Query dengan Pagination
        $products = $query->paginate(15)->appends(['sort' => $sort, 'category' => $categoryId]);

        // Ambil daftar kategori yang HANYA memiliki produk di unit ini
        $categories = Category::whereHas('products', function ($q) use ($unit) {
            $q->where('business_unit_id', $unit->id)->published();
        })->get();

        // Hitung total produk untuk ditampilkan di header toko
        $totalProducts = Product::where('business_unit_id', $unit->id)->published()->count();

        // Jika request dari tombol "Muat Etalase Berikutnya" (Alpine.js Ajax)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'data' => $products->items(),
                'next_page_url' => $products->nextPageUrl(),
            ]);
        }

        return view('shop.show', compact('unit', 'products', 'categories', 'sort', 'categoryId', 'totalProducts'));
    }
}

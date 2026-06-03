<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainBanner;
use App\Models\BusinessUnit;
use App\Models\Product;
use App\Models\Category;


class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Banner & Unit (Hanya untuk load halaman pertama)
        $banners = MainBanner::where('is_active', true)->orderBy('order', 'asc')->get();
        $units = BusinessUnit::where('is_active', true)->get();
        $categories = Category::latest()->get();

        // 2. Logika Sorting
        $sort = $request->query('sort', 'newest');
        $query = Product::with(['category', 'businessUnit', 'variations', 'images'])
            ->where('status', '!=', 'Habis')  // <-- BARIS INI: Sembunyikan status Habis
            ->where('status', '!=', 'Draft') // <-- BARIS INI: Sembunyikan status Draft
            ->published();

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
            default:
                $query->latest();
                break;
        }

        // 3. Ambil data dengan Pagination
        $products = $query->paginate(10);

        // 4. JIKA PERMINTAAN AJAX (Lazy Loading)
        if ($request->ajax()) {
            return response()->json([
                'data' => $products->items(),
                'next_page_url' => $products->nextPageUrl(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
            ]);
        }

        return view('welcome', compact('banners', 'units', 'products', 'sort', 'categories'));
    }

    public function showProduct($slug, $name = null)
    {
        // 1. Tambahkan 'images' dan 'businessUnit.type' ke dalam Eager Loading
        $product = Product::with([
            'category',
            'businessUnit.type', // Dimuat untuk Card Toko di halaman show
            'variations',
            'images' => function ($query) {
                $query->orderBy('sort_order', 'asc'); // Pastikan foto sampul (index 0) terpanggil duluan
            }
        ])->where('slug', $slug)->firstOrFail();

        // 2. Opsional tapi Penting: Cegah akses jika produk masih 'Draft'
        abort_if($product->status === 'Draft', 404, 'Produk tidak ditemukan atau belum dipublikasikan.');

        // 3. Logika SEO URL Anda (Tetap Dipertahankan)
        $expectedName = \Illuminate\Support\Str::slug($product->name);
        if ($name !== $expectedName) {
            return redirect()->route('product.show', ['slug' => $slug, 'name' => $expectedName]);
        }

        return view('products.show', compact('product'));
    }

    public function search(Request $request)
    {
        $querySearch = $request->input('q');
        $sort = $request->query('sort', 'newest');

        // Gunakan logika filter yang sama dengan index
        $query = Product::with(['category', 'businessUnit', 'variations', 'images'])
            ->where('status', '!=', 'Habis')
            ->where('status', '!=', 'Draft')
            ->published();

        // Tambahkan filter pencarian (logika "AND" untuk setiap kata)
        if ($querySearch) {
            $terms = explode(' ', $querySearch);
            foreach ($terms as $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'LIKE', "%{$term}%")
                        ->orWhere('description', 'LIKE', "%{$term}%");
                });
            }
        }

        // Terapkan Sorting
        $this->applySorting($query, $sort);

        $products = $query->paginate(10);

        // Jika AJAX, kembalikan JSON yang persis sama dengan index
        if ($request->ajax()) {
            return response()->json([
                'data' => $products->items(),
                'next_page_url' => $products->nextPageUrl(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
            ]);
        }

        // Tetap ambil data pendukung (Categories, dsb) agar layout konsisten
        $categories = Category::latest()->get();

        return view('products.search-results', compact('products', 'querySearch', 'sort', 'categories'));
    }

    private function applySorting($query, $sort)
    {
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
            default:
                $query->latest();
                break;
        }
    }
}

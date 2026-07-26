<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory;
    use Searchable;

    // Mengizinkan semua kolom diisi secara massal, kecuali 'id'
    protected $guarded = ['id'];

    /*
    |--------------------------------------------------------------------------
    | RELASI DATABASE
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke Unit Usaha
     * Satu produk hanya dimiliki oleh satu Unit Usaha.
     */
    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    /**
     * Relasi ke Kategori
     * Satu produk masuk ke dalam satu Kategori spesifik.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Rumpun Ilmu / Bidang Usaha
     * Satu produk terikat pada satu Rumpun Ilmu utama.
     */
    public function businessField()
    {
        return $this->belongsTo(BusinessField::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS & MUTATORS (Fitur Ekstra)
    |--------------------------------------------------------------------------
    */

    /**
     * Accessor untuk mendapatkan URL gambar produk dengan mudah.
     * Cara panggil di blade: <img src="{{ $product->image_url }}">
     */
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            return asset('storage/' . $this->image_path);
        }

        // Mengembalikan placeholder jika operator belum mengunggah gambar
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=4f46e5&background=e0e7ff&size=400';
    }

    /**
     * Accessor untuk memformat harga ke format Rupiah secara otomatis.
     * Cara panggil di blade: {{ $product->formatted_price }}
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES (Fitur Ekstra)
    |--------------------------------------------------------------------------
    */

    /**
     * Scope untuk memfilter produk yang hanya statusnya 'Tersedia'.
     * Sangat berguna saat menampilkan produk ke masyarakat umum (Beranda).
     * Cara pakai di controller: Product::available()->get();
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'Tersedia');
    }

    /**
     * Scope untuk memfilter produk yang boleh tampil di publik 
     * (Selain yang berstatus 'Draft').
     */
    public function scopePublished($query)
    {
        return $query->where('status', '!=', 'Draft');
    }

    // Tambahkan relasi ini di dalam class Product
    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    protected $casts = [
        'preorder_date' => 'date',
        'is_service' => 'boolean',
        'duration_minutes' => 'integer',
        'business_unit_id' => 'integer',
        'category_id' => 'integer',
        'business_field_id' => 'integer',
        'price' => 'integer',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'stock' => 'integer',
        'reward_points' => 'integer',
        'can_be_ordered_online' => 'integer',
        'is_preorder' => 'boolean',
        'is_price_range' => 'boolean',
        'need_reservation' => 'boolean',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
        ];
    }
}

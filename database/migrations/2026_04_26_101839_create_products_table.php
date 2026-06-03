<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel Business Fields (Bidang Usaha)
            $table->foreignId('business_field_id')->constrained()->onDelete('cascade');
            // Relasi ke tabel Categories (Kategori Produk)
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->bigInteger('price')->default(0); // Menggunakan BigInteger karena nominal Rupiah (IDR) bisa panjang
            $table->integer('stock')->default(0);
            $table->string('image_path')->nullable(); // Lokasi gambar di storage
            $table->boolean('is_active')->default(true); // Status tampil/sembunyi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

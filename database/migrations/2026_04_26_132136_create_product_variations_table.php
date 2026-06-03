<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Terikat dengan produk induk
            $table->string('name'); // Contoh: "Hitam - XL" atau "Rasa Coklat"
            $table->bigInteger('price'); // Harga khusus variasi ini
            $table->integer('stock')->default(0); // Stok khusus variasi ini
            $table->string('image_path')->nullable(); // Gambar khusus variasi ini
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};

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
        Schema::create('business_unit_banners', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel business_units. cascadeOnDelete memastikan jika unit dihapus, gambarnya ikut terhapus.
            $table->foreignId('business_unit_id')->constrained()->cascadeOnDelete();
            $table->string('image_path'); // Alamat penyimpanan gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_unit_banners');
    }
};

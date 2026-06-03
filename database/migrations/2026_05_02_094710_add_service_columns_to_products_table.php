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
        Schema::table('products', function (Blueprint $table) {
            // Penanda apakah produk ini adalah jasa/membutuhkan reservasi
            $table->boolean('is_service')->default(false)->after('can_be_ordered_online');

            // Estimasi waktu pengerjaan (dalam menit), nullable karena barang fisik tidak butuh durasi
            $table->integer('duration_minutes')->nullable()->after('is_service');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_service', 'duration_minutes']);
        });
    }
};

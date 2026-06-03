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
        Schema::table('business_units', function (Blueprint $table) {
            // Menambahkan kolom operating_hours bertipe JSON. 
            // Wajib diberi ->nullable() agar data toko yang sudah ada sebelumnya tidak error.
            // diletakkan setelah kolom close_time atau kolom lain sesuai selera Anda
            $table->json('operating_hours')->nullable()->after('is_manual_open');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            // Menghapus kolom jika sewaktu-waktu kita melakukan rollback
            $table->dropColumn('operating_hours');
        });
    }
};

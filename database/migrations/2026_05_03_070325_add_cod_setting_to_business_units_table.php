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
            // Tambahkan kolom boolean, default-nya true (aktif) atau false (mati) sesuai kebijakan Anda
            $table->boolean('is_cod_enabled')->default(true)->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->dropColumn('is_cod_enabled');
        });
    }
};

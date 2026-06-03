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
            //
            // Hapus is_active jika Anda ingin murni pakai status, atau biarkan saja sebagai flag 'tampil/sembunyi'
            $table->string('status')->default('Tersedia')->after('is_active');
            // Pilihan status nanti: 'Tersedia', 'Habis', 'Coming Soon', 'Pre-Order', 'Draft'
            $table->foreignId('business_unit_id')->after('business_field_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
            $table->dropColumn('status');
            $table->dropForeign(['business_unit_id']);
            $table->dropColumn('business_unit_id');
        });
    }
};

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
            $table->boolean('is_manual_open')->default(true)->after('is_active'); // Toggle buka/tutup darurat
            $table->time('open_time')->nullable()->after('is_manual_open'); // Jam Buka (misal: 08:00)
            $table->time('close_time')->nullable()->after('open_time'); // Jam Tutup (misal: 17:00)
            $table->text('store_address')->nullable()->after('close_time'); // Alamat fisik
            $table->string('store_phone')->nullable()->after('store_address'); // Kontak toko
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            //
        });
    }
};

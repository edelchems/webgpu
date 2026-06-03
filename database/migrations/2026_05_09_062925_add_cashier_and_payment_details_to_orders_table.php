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
        Schema::table('orders', function (Blueprint $table) {
            //
            // Menambahkan Keterangan Transaksi
            $table->text('keterangan_transaksi')
                  ->nullable()
                  ->after('notes'); // Opsional: letakkan setelah catatan pelanggan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
            $table->dropColumn('keterangan_transaksi');
        });
    }
};

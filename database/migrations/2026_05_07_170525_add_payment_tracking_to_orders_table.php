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
        Schema::table('orders', function (Blueprint $table) {
            // 1. Status Pembayaran (Belum Bayar / Sudah Bayar)
            $table->string('payment_status')->default('belum bayar')->after('status');

            // 2. Waktu Pembayaran Berhasil
            $table->timestamp('paid_at')->nullable()->after('payment_status');

            // 3. Status Serah Terima Uang Kas (untuk transaksi COD)
            // 'none' = Bukan COD, 'pending' = Uang di kasir, 'handover' = Sudah diserahkan ke sistem
            $table->string('cash_handover_status')->default('none')->after('paid_at');
            $table->timestamp('handover_at')->nullable()->after('cash_handover_status');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'paid_at', 'cash_handover_status', 'handover_at']);
        });
    }
};

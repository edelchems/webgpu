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
            // Menentukan apakah pesanan dari web (online) atau kasir (offline)
            $table->string('sales_channel')->default('online')->after('id');

            // Menghubungkan ke kasir yang melayani
            $table->foreignId('cashier_id')->nullable()->constrained('users')->after('user_id');

            // Data nominal untuk transaksi tunai
            $table->decimal('amount_tendered', 15, 2)->nullable()->after('grand_total'); // Uang diterima
            $table->decimal('change_amount', 15, 2)->nullable()->after('amount_tendered'); // Kembalian
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};

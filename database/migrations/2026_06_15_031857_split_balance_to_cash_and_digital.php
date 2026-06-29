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
        // 1. Modifikasi Tabel Unit Usaha
        Schema::table('business_units', function (Blueprint $table) {
            $table->bigInteger('digital_balance')->default(0)->after('cash_balance');
        });

        // 2. Modifikasi Tabel Induk Pusat (Gugus)
        Schema::table('gugus_accounts', function (Blueprint $table) {
            $table->bigInteger('digital_balance')->default(0)->after('balance');
        });

        // 3. Modifikasi Tabel Transaksi (Agar log mencatat metode saldonya)
        Schema::table('financial_transactions', function (Blueprint $table) {
            $table->enum('wallet_type', ['cash', 'digital'])->default('cash')->after('type');
        });

        Schema::table('gugus_transactions', function (Blueprint $table) {
            $table->enum('wallet_type', ['cash', 'digital'])->default('cash')->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->dropColumn('digital_balance');
        });

        Schema::table('gugus_accounts', function (Blueprint $table) {
            $table->dropColumn('digital_balance');
        });

        Schema::table('financial_transactions', function (Blueprint $table) {
            $table->dropColumn('wallet_type');
        });

        Schema::table('gugus_transactions', function (Blueprint $table) {
            $table->dropColumn('wallet_type');
        });
    }
};

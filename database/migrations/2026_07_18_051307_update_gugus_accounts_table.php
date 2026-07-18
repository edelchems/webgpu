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
        Schema::table('gugus_accounts', function (Blueprint $table) {
            //
            Schema::table('gugus_accounts', function (Blueprint $table) {
                // 1. Mengubah nama kolom 'balance' menjadi 'cash_balance'
                $table->renameColumn('balance', 'cash_balance');

                // 2. Menambahkan kolom baru 'debt_balance' tepat setelah 'cash_balance'
                $table->bigInteger('debt_balance')->default(0)->after('cash_balance');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gugus_accounts', function (Blueprint $table) {
            //
            Schema::table('gugus_accounts', function (Blueprint $table) {
                // Rollback: Hapus kolom 'debt_balance'
                $table->dropColumn('debt_balance');

                // Rollback: Kembalikan nama 'cash_balance' menjadi 'balance'
                $table->renameColumn('cash_balance', 'balance');
            });
        });
    }
};

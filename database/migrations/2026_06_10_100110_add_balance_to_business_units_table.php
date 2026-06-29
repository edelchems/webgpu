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
            //
            $table->bigInteger('cash_balance')->default(0)->after('name');
            $table->bigInteger('debt_balance')->default(0)->after('cash_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            //
            $table->dropColumn('cash_balance');
            $table->dropColumn('debt_balance');
        });
    }
};

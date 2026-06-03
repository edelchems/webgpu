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
        // Menambah kolom di tabel products
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_price_range')->default(false);
            $table->integer('min_price')->nullable();
            $table->integer('max_price')->nullable();
        });

        // Menambah kolom di tabel carts
        Schema::table('carts', function (Blueprint $table) {
            $table->boolean('is_confirmed')->default(true);
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_price_range', 'min_price', 'max_price']);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('is_confirmed');
        });
    }
};

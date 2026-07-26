<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('store_delivery_rates', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel business_units
            $table->foreignId('business_unit_id')->constrained('business_units')->cascadeOnDelete();

            // Rentang jarak (Contoh: min 0, max 1)
            $table->decimal('min_distance', 8, 2); // Jarak minimal (Km)
            $table->decimal('max_distance', 8, 2); // Jarak maksimal (Km)

            // Harga (Contoh: 2000)
            $table->integer('price')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('store_delivery_rates');
    }
};

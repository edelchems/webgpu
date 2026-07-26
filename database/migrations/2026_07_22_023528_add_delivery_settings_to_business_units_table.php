<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('business_units', function (Blueprint $table) {
            // Ceklis apakah melayani pengiriman toko (default: false/tidak)
            $table->boolean('is_store_delivery_active')->default(false)->after('longitude');

            // Jarak maksimal dalam Kilometer (misal: 15.5 km)
            $table->decimal('max_delivery_distance', 8, 2)->nullable()->after('is_store_delivery_active');
        });
    }

    public function down()
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->dropColumn(['is_store_delivery_active', 'max_delivery_distance']);
        });
    }
};

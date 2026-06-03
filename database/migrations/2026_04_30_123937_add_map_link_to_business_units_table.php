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
        Schema::table('business_units', function (Blueprint $table) {
            // Menyimpan URL / Link dari Google Maps
            $table->text('store_map_link')->nullable()->after('store_address');
        });
    }

    public function down()
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->dropColumn('store_map_link');
        });
    }
};

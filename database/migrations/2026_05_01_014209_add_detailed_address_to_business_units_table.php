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
            $table->string('store_province')->nullable()->after('store_address');
            $table->string('store_city')->nullable()->after('store_province');
            $table->string('store_district')->nullable()->after('store_city');
            $table->string('store_postal_code')->nullable()->after('store_district');
        });
    }

    public function down()
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->dropColumn(['store_province', 'store_city', 'store_district', 'store_postal_code']);
        });
    }
};

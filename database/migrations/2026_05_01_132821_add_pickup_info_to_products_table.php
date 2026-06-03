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
        Schema::table('products', function (Blueprint $table) {
            // Menentukan metode: 'shipping' atau 'pickup'
            $table->string('delivery_method')->default('shipping')->after('status');
            $table->string('pickup_time_info')->nullable()->after('delivery_method');
            $table->string('pickup_location')->nullable()->after('pickup_time_info');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['delivery_method', 'pickup_time_info', 'pickup_location']);
        });
    }
};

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
        Schema::table('business_unit_types', function (Blueprint $table) {
            // Menambahkan kolom description yang boleh kosong (nullable)
            $table->text('description')->nullable()->after('fee_percentage');
        });
    }

    public function down()
    {
        Schema::table('business_unit_types', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};

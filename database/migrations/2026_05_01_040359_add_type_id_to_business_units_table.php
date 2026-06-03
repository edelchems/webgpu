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
            // Kita buat nullable() dulu agar data unit usaha yang sudah ada sebelumnya tidak error
            $table->foreignId('business_unit_type_id')->nullable()->after('id')
                ->constrained('business_unit_types')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->dropForeign(['business_unit_type_id']);
            $table->dropColumn('business_unit_type_id');
        });
    }
};

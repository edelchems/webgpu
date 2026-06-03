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
        Schema::create('business_units', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Unit Usaha (ex: Pusat Rekayasa Manufaktur)
            $table->string('abbreviation')->unique(); // Singkatan (ex: PRM)
            $table->string('business_field'); // Bidang Usaha (ex: Teknologi, Kuliner, Fashion)
            $table->text('description')->nullable(); // Deskripsi singkat
            $table->boolean('is_active')->default(true); // Status operasi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_units');
    }
};

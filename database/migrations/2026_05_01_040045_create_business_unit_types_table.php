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
        Schema::create('business_unit_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama jenis (UMKM, Mahasiswa, GPU, dll)
            $table->decimal('fee_percentage', 5, 2)->default(0); // Persentase retribusi (Misal: 10.00)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_unit_types');
    }
};

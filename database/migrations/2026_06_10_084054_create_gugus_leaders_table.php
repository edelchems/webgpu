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
        Schema::create('gugus_leaders', function (Blueprint $table) {
            $table->id();
            // Mengacu ke tabel users
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Periode jabatan (contoh: "2026-2030")
            $table->string('period_name')->nullable();

            // Status ketua saat ini
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gugus_leaders');
    }
};

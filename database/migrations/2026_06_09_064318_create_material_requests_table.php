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
        Schema::create('material_requests', function (Blueprint $table) {
            $table->id();
            
            // Info Umum Dokumen
            $table->foreignId('business_unit_id')->constrained('business_units')->cascadeOnDelete();
            
            // Status & Tracking
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('notes')->nullable(); // Catatan persetujuan/penolakan
            $table->string('receipt_file')->nullable(); // Bukti nota total (opsional)
            
            // User Tracking
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_requests');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_request_items', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Dokumen Induk (Header)
            $table->foreignId('material_request_id')->constrained('material_requests')->cascadeOnDelete();
            
            // Detail Spesifik Barang
            $table->string('item_name');
            $table->text('specification')->nullable();
            $table->integer('qty');
            $table->string('unit', 50);
            $table->integer('unit_price');
            $table->integer('total_price'); 
            $table->string('reference_link')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_request_items');
    }
};
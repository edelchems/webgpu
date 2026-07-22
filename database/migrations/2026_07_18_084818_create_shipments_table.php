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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id'); // Relasi ke tabel pesanan/transaksi Anda
            $table->string('biteship_order_id')->nullable(); // ID Order dari Biteship
            $table->string('courier_name'); // Contoh: 'grab', 'gojek', 'jne'
            $table->string('courier_service'); // Contoh: 'instant', 'reguler'
            $table->decimal('shipping_cost', 15, 2); // Harga ongkir
            $table->string('tracking_number')->nullable(); // Nomor resi / link tracking
            $table->string('status')->default('pending'); // pending, picking_up, delivering, dropped

            // Data Penerima
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->string('recipient_address');
            $table->string('destination_latitude')->nullable(); // Wajib untuk kurir instan
            $table->string('destination_longitude')->nullable(); // Wajib untuk kurir instan

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};

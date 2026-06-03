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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('address_id')->nullable()->constrained()->onDelete('set null'); // Mengambil data alamat

            $table->string('invoice_number')->unique();
            $table->bigInteger('subtotal');
            $table->bigInteger('shipping_cost')->default(0); // Ongkos kirim
            $table->bigInteger('grand_total');

            // Status pesanan ala e-commerce
            $table->enum('status', ['Belum Bayar', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan','Draft'])->default('Belum Bayar');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable(); // Catatan pembeli

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

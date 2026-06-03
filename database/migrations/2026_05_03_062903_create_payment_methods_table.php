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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Transfer BRI, COD, QRIS
            $table->string('account_number')->nullable(); // Contoh: 0011-2233-4455-667
            $table->string('account_name')->nullable(); // Contoh: a.n. Gugus Pengelola Usaha FTK

            // Pengaturan Biaya (Admin/Handling Fee)
            $table->enum('fee_type', ['fixed', 'percent'])->default('fixed');
            $table->decimal('fee_amount', 12, 2)->default(0); // Bisa berisi 15000 (fixed) atau 2.5 (percent)

            $table->text('instruction')->nullable(); // Instruksi pembayaran
            $table->boolean('is_active')->default(true); // Status aktif/tidak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};

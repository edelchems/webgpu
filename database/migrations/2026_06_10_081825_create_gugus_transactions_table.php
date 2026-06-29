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
        Schema::create('gugus_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gugus_account_id')->constrained('gugus_accounts')->cascadeOnDelete();

            $table->enum('type', ['income', 'expense']);
            $table->bigInteger('amount');
            $table->string('description');
            $table->bigInteger('balance_after'); // Saldo setelah transaksi (untuk audit)

            // Referensi ke transaksi (Contoh: 'material_request' untuk modal keluar, 'unit_repayment' untuk pengembalian dana)
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            // Siapa yang mengeksekusi/menyetujui (Ketua Gugus)
            $table->foreignId('created_by')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gugus_transactions');
    }
};

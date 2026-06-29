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
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_unit_id')->constrained('business_units')->cascadeOnDelete();

            // Jenis transaksi
            $table->enum('type', ['income', 'expense', 'repayment_to_induk']);

            $table->bigInteger('amount');
            $table->string('description');

            // Mencatat sisa saldo tepat setelah transaksi terjadi (untuk keperluan audit)
            $table->bigInteger('balance_after');

            // Referensi opsional (misal sumber nota atau ID dokumen)
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            // Siapa operator yang mengeksekusi
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};

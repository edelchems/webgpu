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
        Schema::create('gugus_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Kas Induk Gugus Pengelola Usaha FTK');
            $table->bigInteger('balance')->default(0); // Total Saldo Induk
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gugus_accounts');
    }
};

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
        Schema::table('business_units', function (Blueprint $table) {
            $table->string('hero_image')->nullable()->after('description'); // Untuk Slider/Banner
            $table->text('about_text')->nullable()->after('hero_image'); // Penjelasan detail unit
            $table->json('faqs')->nullable()->after('about_text'); // Format JSON untuk Pertanyaan & Jawaban
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            //
        });
    }
};

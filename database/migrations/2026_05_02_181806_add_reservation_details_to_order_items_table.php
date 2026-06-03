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
        Schema::table('order_items', function (Blueprint $table) {
            $table->date('reservation_date')->nullable()->after('product_data');
            $table->time('reservation_time')->nullable()->after('reservation_date');
            $table->text('note')->nullable()->after('reservation_time');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['reservation_date', 'reservation_time', 'note']);
        });
    }
};

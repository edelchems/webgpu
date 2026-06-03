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
        Schema::table('orders', function (Blueprint $table) {
            //// Tambahkan kolom ini jika belum ada
            $table->decimal('admin_fee', 15, 2)->default(0)->after('shipping_cost');
            $table->decimal('payment_fee', 15, 2)->default(0)->after('admin_fee');
            $table->decimal('ppn_fee', 15, 2)->default(0)->after('payment_fee');

            $table->json('items_snapshot')->nullable()->after('status');
            $table->json('user_snapshot')->nullable()->after('items_snapshot');
            $table->string('snap_token')->nullable()->after('user_snapshot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'admin_fee', 'payment_fee', 'ppn_fee', 
                'items_snapshot', 'user_snapshot', 'snap_token'
            ]);
        });
    }
};

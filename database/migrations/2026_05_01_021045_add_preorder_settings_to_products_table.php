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
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_preorder')->default(false)->after('status');
            $table->string('preorder_type')->nullable()->after('is_preorder'); // 'days' atau 'date'
            $table->integer('preorder_days')->nullable()->after('preorder_type'); // Jika tipe = 'days'
            $table->date('preorder_date')->nullable()->after('preorder_days'); // Jika tipe = 'date'
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_preorder', 'preorder_type', 'preorder_days', 'preorder_date']);
        });
    }
};

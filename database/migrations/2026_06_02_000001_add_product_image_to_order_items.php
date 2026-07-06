<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('order_items') && ! Schema::hasColumn('order_items', 'product_image')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('product_image')->nullable()->after('product_name');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'product_image')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('product_image');
            });
        }
    }
};

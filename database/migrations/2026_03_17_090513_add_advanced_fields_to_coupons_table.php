<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('coupons', function (Blueprint $table) {

            $table->unsignedBigInteger('product_id')->nullable();

            $table->decimal('min_order_amount', 10, 2)->default(0);

            $table->integer('usage_limit')->nullable();

            $table->integer('used_count')->default(0);

            $table->boolean('is_first_order')->default(false);

        });
    }

    public function down()
    {
        Schema::table('coupons', function (Blueprint $table) {

            $table->dropColumn([
                'product_id',
                'min_order_amount',
                'usage_limit',
                'used_count',
                'is_first_order'
            ]);

        });
    }
};
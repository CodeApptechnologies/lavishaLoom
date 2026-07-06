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
            // razorpay_payment_id and razorpay_order_id already exist in base table
            // only add the new fields
            $table->string('razorpay_signature')->nullable();
            $table->text('payment_gateway_response')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('razorpay_signature');
            $table->dropColumn('payment_gateway_response');
        });
    }
};

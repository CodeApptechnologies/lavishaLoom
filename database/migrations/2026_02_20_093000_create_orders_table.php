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
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            // Unique Order Number (Example: LL20260001)
            $table->string('order_number')->unique();

            // Customer Relation
            $table->unsignedBigInteger('customer_id')->index();

            // Order Amount
            $table->decimal('total_amount', 10, 2);

            // Payment Info
            $table->enum('payment_method', ['online', 'cod']);

            $table->enum('payment_status', ['pending', 'success', 'failed'])
                  ->default('pending');

            // Order Status Tracking
            $table->enum('order_status', [
                'pending',
                'confirmed',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending');

            // Razorpay Fields
            $table->string('razorpay_order_id')->nullable()->index();
            $table->string('razorpay_payment_id')->nullable()->index();

            // Invoice Number
            $table->string('invoice_number')->nullable()->unique();

            // Address Relation
            $table->unsignedBigInteger('address_id')->index();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Foreign Keys
            |--------------------------------------------------------------------------
            */

            $table->foreign('customer_id')
                  ->references('id')
                  ->on('customers')
                  ->onDelete('cascade');

            $table->foreign('address_id')
                  ->references('id')
                  ->on('customer_addresses')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
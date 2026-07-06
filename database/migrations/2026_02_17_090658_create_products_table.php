<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relation
            |--------------------------------------------------------------------------
            */
            $table->foreignId('category_id')
                  ->constrained()
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | Basic Info
            |--------------------------------------------------------------------------
            */
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Pricing
            |--------------------------------------------------------------------------
            */
            $table->decimal('product_cost', 10, 2)->nullable();   // MRP
            $table->decimal('cod_price', 10, 2);
            $table->decimal('online_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();

            // NEW: GST Amount (calculated)
            $table->decimal('gst_amount', 10, 2)->default(0);

            // NEW: Final price after GST
            $table->decimal('final_price', 10, 2)->default(0);

            $table->boolean('coupon_applicable')->default(false);

            /*
            |--------------------------------------------------------------------------
            | Inventory
            |--------------------------------------------------------------------------
            */
            $table->integer('stock_quantity')->default(0);

            /*
            |--------------------------------------------------------------------------
            | Images
            |--------------------------------------------------------------------------
            */
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->string('image3')->nullable();
            $table->string('image4')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
            $table->boolean('status')->default(true);

            $table->timestamps();

            // NEW: Soft Delete
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
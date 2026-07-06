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

            // HSN Code
            $table->string('hsn_code')
                  ->nullable()
                  ->after('product_name');

            // GST Percentage (e.g. 5, 12, 18)
            $table->decimal('gst_percent', 5, 2)
                  ->default(0)
                  ->after('hsn_code');

            // GST Amount for that line item
            $table->decimal('gst_amount', 10, 2)
                  ->default(0)
                  ->after('total_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {

            $table->dropColumn([
                'hsn_code',
                'gst_percent',
                'gst_amount'
            ]);

        });
    }
};
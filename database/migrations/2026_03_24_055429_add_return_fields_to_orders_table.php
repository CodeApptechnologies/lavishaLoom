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

            // ✅ Return fields
            if (!Schema::hasColumn('orders', 'return_reason')) {
                $table->text('return_reason')->nullable();
            }

            if (!Schema::hasColumn('orders', 'return_image')) {
                $table->string('return_image')->nullable();
            }

            // ✅ Exchange fields (future safe)
            if (!Schema::hasColumn('orders', 'exchange_reason')) {
                $table->text('exchange_reason')->nullable();
            }

            if (!Schema::hasColumn('orders', 'exchange_image')) {
                $table->string('exchange_image')->nullable();
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            if (Schema::hasColumn('orders', 'return_reason')) {
                $table->dropColumn('return_reason');
            }

            if (Schema::hasColumn('orders', 'return_image')) {
                $table->dropColumn('return_image');
            }

            if (Schema::hasColumn('orders', 'exchange_reason')) {
                $table->dropColumn('exchange_reason');
            }

            if (Schema::hasColumn('orders', 'exchange_image')) {
                $table->dropColumn('exchange_image');
            }

        });
    }
};
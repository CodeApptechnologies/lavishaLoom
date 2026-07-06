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

            // Return tracking columns
            $table->timestamp('return_requested_at')->nullable()->after('order_status');
            $table->timestamp('return_approved_at')->nullable()->after('return_requested_at');
            $table->timestamp('return_declined_at')->nullable()->after('return_approved_at');

            $table->text('return_decline_reason')->nullable()->after('return_declined_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn([
                'return_requested_at',
                'return_approved_at',
                'return_declined_at',
                'return_decline_reason'
            ]);

        });
    }
};
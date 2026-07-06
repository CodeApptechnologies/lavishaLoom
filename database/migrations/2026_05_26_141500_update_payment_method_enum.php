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
        // MySQL compatible approach - just ensure payment_method can hold the values
        Schema::table('orders', function (Blueprint $table) {
            // This is already properly set in the base migration
            // No changes needed for MySQL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Skipped
    }
};

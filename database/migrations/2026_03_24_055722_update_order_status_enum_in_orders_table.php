<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ✅ MySQL compatible approach - drop and recreate
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_status');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_status')->default('pending');
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // optional rollback (not required)
    }
};